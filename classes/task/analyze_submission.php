<?php
// This file is part of Moodle - https://moodle.org/
//
// Moodle is free software: you can redistribute it and/or modify
// it under the terms of the GNU General Public License as published by
// the Free Software Foundation, either version 3 of the License, or
// (at your option) any later version.
//
// Moodle is distributed in the hope that it will be useful,
// but WITHOUT ANY WARRANTY; without even the implied warranty of
// MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
// GNU General Public License for more details.
//
// You should have received a copy of the GNU General Public License
// along with Moodle.  If not, see <https://www.gnu.org/licenses/>.

/**
 * Adhoc task that analyses one assignment submission.
 *
 * @package    plagiarism_dixeo
 * @copyright  2026 Dixeo (contact@dixeo.com)
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

namespace plagiarism_dixeo\task;

use local_dixeo\dto\job_quota;
use local_dixeo\exception\consent_required_exception;
use local_dixeo\exception\job_quota_exceeded_exception;
use local_dixeo\external\service_factory;
use local_dixeo\service\assign_ux_service;
use plagiarism_dixeo\authorship\author_storage;
use plagiarism_dixeo\authorship\authorship;
use plagiarism_dixeo\authorship\authorship_persistence_adapter;
use plagiarism_dixeo\automation\analysis_gate;
use plagiarism_dixeo\event\analysis_requested;
use plagiarism_dixeo\event\authorship_checked;
use plagiarism_dixeo\external\assign_access;
use plagiarism_dixeo\feedback\presubmission_feedback_storage;

/**
 * Runs the Dixeo review and authorship checks for a submission outside the student's request.
 *
 * Failures are rethrown so Moodle retries the task with its usual backoff; the analysis is
 * rerun from scratch on retry rather than resumed, because a partial result would be
 * misleading to both student and teacher.
 *
 * On the upload trigger every job counts toward the student's hourly job quota for the
 * assignment ({@see assign_access::student_job_quota()}). The task runs as the student, so it
 * shares that budget with the student's manual Analyze and authorship checks. Once the quota is
 * used up the task sends nothing and is not retried. Manual Analyze on an unchanged submission
 * returns the stored feedback, and a settled authorship check returns the stored record, without
 * a job; a manual Analyze of a newer version is refused until the quota frees up. Only a final
 * Submit on the submit trigger sends without a quota; every other run (an editable save on an
 * assignment without the submit button, an upload, a retry) counts toward the student's quota.
 */
class analyze_submission extends \core\task\adhoc_task {
    /** @var string Component the stored analysis belongs to. */
    private const COMPONENT = 'mod_assign';

    /** @var string Area the stored analysis belongs to. */
    private const AREA = 'submission';

    /**
     * Human readable task name.
     *
     * @return string
     */
    public function get_name(): string {
        return get_string('task_analyze_submission', 'plagiarism_dixeo');
    }

    /**
     * Analyse the submission named in the task data.
     *
     * @throws \moodle_exception When the analysis cannot be completed.
     */
    public function execute(): void {
        global $CFG, $DB;

        $data = (array) $this->get_custom_data();
        $cmid = (int) ($data['cmid'] ?? 0);
        $courseid = (int) ($data['courseid'] ?? 0);
        $userid = (int) ($data['userid'] ?? 0);
        $submissionid = (int) ($data['submissionid'] ?? 0);

        if ($cmid <= 0 || $courseid <= 0 || $userid <= 0 || $submissionid <= 0) {
            mtrace('plagiarism_dixeo: incomplete task data, nothing to analyse.');
            return;
        }

        require_once($CFG->dirroot . '/plagiarism/dixeo/lib.php');
        if (!\plagiarism_plugin_dixeo::enabled_for_course($courseid)) {
            mtrace('plagiarism_dixeo: Dixeo is off for this course, skipping analysis.');
            return;
        }

        // An administrator or teacher may have opted out since the submission was made.
        if (!analysis_gate::is_available() || !analysis_gate::automatic_analysis_enabled($cmid)) {
            mtrace("plagiarism_dixeo: analysis is switched off for course module $cmid, skipping.");
            return;
        }

        $submission = $DB->get_record(
            'assign_submission',
            ['id' => $submissionid, 'userid' => $userid],
            'id,timemodified,attemptnumber'
        );
        if (!$submission) {
            mtrace("plagiarism_dixeo: submission $submissionid no longer exists, skipping.");
            return;
        }

        $context = \context_module::instance($cmid);
        analysis_requested::create([
            'context' => $context,
            'relateduserid' => $userid,
            'other' => ['itemid' => $submissionid],
        ])->trigger();

        $bounded = empty($data['finalsubmit']) || analysis_gate::get_trigger() === analysis_gate::TRIGGER_UPLOAD;
        $service = service_factory::get_assign_ux_service(new authorship_persistence_adapter());

        // Terms withdrawn or the job quota used up since queueing: a retry would not help.
        try {
            if (\plagiarism_plugin_dixeo::is_enabled_for_activity($cmid)) {
                $this->store_review($service, $context, $submission, $courseid, $cmid, $userid, $bounded);
            }
            $this->store_authorship($service, $context, $submission, $courseid, $cmid, $userid, $bounded);
        } catch (consent_required_exception $e) {
            mtrace('plagiarism_dixeo: terms not current, nothing sent.');
        } catch (job_quota_exceeded_exception $e) {
            mtrace('plagiarism_dixeo: job limit reached for this student and assignment, skipping.');
        }
    }

    /**
     * Run the pre-submission review and store the feedback it produced.
     *
     * @param assign_ux_service $service Dixeo assign service.
     * @param \context_module $context Activity context.
     * @param \stdClass $submission Submission being analysed.
     * @param int $courseid Course id.
     * @param int $cmid Assignment course module id.
     * @param int $userid Student user id.
     * @param bool $bounded Whether the job counts toward the student's job quota for the assignment.
     * @throws \moodle_exception When the review does not complete.
     * @throws job_quota_exceeded_exception When the student's job quota for the assignment is used up.
     */
    private function store_review(
        assign_ux_service $service,
        \context_module $context,
        \stdClass $submission,
        int $courseid,
        int $cmid,
        int $userid,
        bool $bounded = false
    ): void {
        global $DB;

        $operation = $service->submit_review_and_wait(
            $courseid,
            $cmid,
            $userid,
            $bounded ? assign_access::student_job_quota() : null
        );
        if (!$operation->completed) {
            throw new \moodle_exception('automation_review_incomplete', 'plagiarism_dixeo');
        }

        $mapped = $service->map_review_result($operation->result);
        if (isset($mapped['error'])) {
            throw new \moodle_exception('automation_review_failed', 'plagiarism_dixeo', '', $mapped['error']);
        }

        $transaction = $DB->start_delegated_transaction();
        presubmission_feedback_storage::create_record(
            $userid,
            self::COMPONENT,
            self::AREA,
            (int) $submission->id,
            $mapped['feedback_html'],
            (int) $submission->timemodified,
            (int) $submission->attemptnumber
        );
        $transaction->allow_commit();
    }

    /**
     * Run the authorship check and store its result, including any verification quiz.
     *
     * The decision and the write run under the per-submission lock shared with check_authorship,
     * on a record read under that lock. While another request holds it, this step is skipped.
     *
     * @param assign_ux_service $service Dixeo assign service.
     * @param \context_module $context Activity context.
     * @param \stdClass $submission Submission being analysed.
     * @param int $courseid Course id.
     * @param int $cmid Assignment course module id.
     * @param int $userid Student user id.
     * @param bool $bounded Whether the jobs count toward the student's job quota for the assignment.
     * @throws \moodle_exception When the authorship check does not complete.
     * @throws job_quota_exceeded_exception When the student's job quota for the assignment is used up.
     */
    private function store_authorship(
        assign_ux_service $service,
        \context_module $context,
        \stdClass $submission,
        int $courseid,
        int $cmid,
        int $userid,
        bool $bounded = false
    ): void {
        global $DB;

        $coursecontext = \context_course::instance($courseid);
        if (!authorship::is_enabled($context)) {
            return;
        }

        $lock = authorship::acquire_lock('authorship_submission_' . (int) $submission->id);
        if (!$lock) {
            // The request that holds the lock stores the result; throwing would retry the whole task.
            mtrace("plagiarism_dixeo: an authorship check for submission {$submission->id} is running, skipping.");
            return;
        }
        try {
            $existing = author_storage::get_record_by_context($userid, self::COMPONENT, self::AREA, (int) $submission->id);
            if ($existing && authorship::is_settled($existing)) {
                mtrace("plagiarism_dixeo: authorship already recorded for submission {$submission->id}, skipping.");
                return;
            }

            // The confidence step reserves room for the quiz, as check_authorship does.
            $quizon = \plagiarism_dixeo\feature_settings::verification_quiz_on($context);
            $confidence = $this->run_authorship_step(
                $service,
                $courseid,
                $cmid,
                $userid,
                assign_ux_service::MODE_CONFIDENCE,
                [],
                $bounded ? assign_access::student_job_quota($quizon ? 2 : 1) : null
            );
            $score = (float) $confidence['confidence'];

            $quizdata = null;
            $config = \plagiarism_plugin_dixeo::get_activity_config($cmid);
            $threshold = (float) $config[\plagiarism_dixeo\feature_settings::THRESHOLD];
            if ($quizon && authorship::is_quiz_required($score, $threshold)) {
                $counts = authorship::get_question_counts();
                $quiz = $this->run_authorship_step(
                    $service,
                    $courseid,
                    $cmid,
                    $userid,
                    assign_ux_service::MODE_QUIZ,
                    [
                        'initialConfidence' => $score,
                        'trueFalseCount' => $counts['true_false'],
                        'multipleChoiceCount' => $counts['multiple_choice'],
                        'openCount' => $counts['open'],
                    ],
                    $bounded ? assign_access::student_job_quota() : null
                );
                $quizdata = ['questions' => $quiz['questions']];
            }

            $transaction = $DB->start_delegated_transaction();
            $record = author_storage::create_record($userid, self::COMPONENT, self::AREA, (int) $submission->id, [
                'initial_confidence' => $score,
                'initial_explanation' => (string) ($confidence['explanation'] ?? ''),
                'quiz_data' => $quizdata,
                'source_timemodified' => (int) $submission->timemodified,
                'source_attempt' => (int) $submission->attemptnumber,
            ]);
            if (!$record) {
                throw new \moodle_exception('automation_authorship_failed', 'plagiarism_dixeo');
            }
            $transaction->allow_commit();

            authorship_checked::create([
                'context' => $context,
                'objectid' => (int) $record->id,
                'relateduserid' => $userid,
                'other' => ['status' => $record->status],
            ])->trigger();
        } finally {
            $lock->release();
        }
    }

    /**
     * Run one authorship step and return its mapped result.
     *
     * @param assign_ux_service $service Dixeo assign service.
     * @param int $courseid Course id.
     * @param int $cmid Assignment course module id.
     * @param int $userid Student user id.
     * @param string $mode Authorship mode.
     * @param array $options Mode-specific options.
     * @param job_quota|null $quota Limit on the student's recent jobs for this assignment, or null for none.
     * @return array Mapped result.
     * @throws \moodle_exception When the step does not complete.
     * @throws job_quota_exceeded_exception When the quota is used up.
     */
    private function run_authorship_step(
        assign_ux_service $service,
        int $courseid,
        int $cmid,
        int $userid,
        string $mode,
        array $options = [],
        ?job_quota $quota = null
    ): array {
        $operation = $service->submit_authorship_and_wait($courseid, $cmid, $userid, $mode, $options, $quota);
        if (!$operation->completed) {
            throw new \moodle_exception('automation_authorship_incomplete', 'plagiarism_dixeo', '', $mode);
        }

        $mapped = $service->map_authorship_result($mode, $operation->result);
        if (isset($mapped['error'])) {
            throw new \moodle_exception('automation_authorship_failed', 'plagiarism_dixeo', '', $mapped['error']);
        }

        return $mapped;
    }
}
