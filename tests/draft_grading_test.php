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
 * Tests for teacher-confirmed draft grading.
 *
 * @package    plagiarism_dixeo
 * @category   test
 * @copyright  2026 Dixeo (contact@dixeo.com)
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

namespace plagiarism_dixeo;

use local_dixeo\dto\job_quota;
use local_dixeo\dto\operation_result;
use local_dixeo\exception\job_quota_exceeded_exception;
use local_dixeo\external\service_factory;
use local_dixeo\service\assign_ux_service;
use plagiarism_dixeo\automation\analysis_gate;
use plagiarism_dixeo\external\get_grade_draft;
use plagiarism_dixeo\feedback\grade_feedback_storage;
use plagiarism_dixeo\grading\grade_applier;
use plagiarism_dixeo\task\apply_draft_grade;
use plagiarism_dixeo\task\stage_draft_grade;

/**
 * A proposed grade is stored and, when automatic grading is on, written to the gradebook as the
 * teacher who switched it on.
 *
 * @covers \plagiarism_dixeo\external\get_grade_draft
 * @covers \plagiarism_dixeo\feedback\grade_feedback_storage
 * @covers \plagiarism_dixeo\grading\grade_applier
 * @covers \plagiarism_dixeo\observer::submission_graded
 * @covers \plagiarism_dixeo\observer::submission_submitted
 * @covers \plagiarism_dixeo\task\stage_draft_grade
 * @covers \plagiarism_dixeo\task\apply_draft_grade
 */
final class draft_grading_test extends \advanced_testcase {
    /** @var \stdClass Course holding the assignment under test. */
    private $course;

    /** @var \stdClass Assignment used by the tests. */
    private $assign;

    /** @var \stdClass Student being graded. */
    private $student;

    /** @var \stdClass Teacher doing the grading. */
    private $teacher;

    /** @var int Id of the student's submission. */
    private $submissionid;

    public function setUp(): void {
        global $CFG, $DB;

        parent::setUp();
        $this->resetAfterTest(true);
        $this->getDataGenerator()->get_plugin_generator('local_dixeo')->enable_dixeo();

        $CFG->enableplagiarism = 1;
        set_config('assignment_feedback_enabled', 1, 'plagiarism_dixeo');
        set_config('grading_enabled', 1, 'plagiarism_dixeo');
        set_config('assign_trigger', analysis_gate::TRIGGER_SUBMIT, 'plagiarism_dixeo');

        $this->course = $this->getDataGenerator()->create_course();
        $this->assign = $this->getDataGenerator()->create_module('assign', ['course' => $this->course->id]);
        $this->student = $this->getDataGenerator()->create_and_enrol($this->course, 'student');
        $this->getDataGenerator()->get_plugin_generator('local_dixeo')
            ->create_terms_acceptance(['userid' => (int) $this->student->id]);
        $this->teacher = $this->getDataGenerator()->create_and_enrol($this->course, 'editingteacher');

        $now = time();
        $this->submissionid = (int) $DB->insert_record('assign_submission', (object) [
            'assignment' => $this->assign->id,
            'userid' => $this->student->id,
            'timecreated' => $now,
            'timemodified' => $now,
            'status' => 'submitted',
            'groupid' => 0,
            'attemptnumber' => 0,
            'latest' => 1,
        ]);

        \local_dixeo\external\service_factory::get_settings_config()->set(
            'plagiarism_dixeo',
            'enable_auto_grading',
            \context_module::instance((int) $this->assign->cmid),
            '1',
            false
        );
    }

    protected function tearDown(): void {
        service_factory::reset();
        parent::tearDown();
    }

    /**
     * Store a draft grade as the task would.
     *
     * @param array $result Grading result to store.
     * @return \stdClass
     */
    private function store_draft(array $result = []): \stdClass {
        return grade_feedback_storage::create_record(
            (int) $this->student->id,
            'mod_assign',
            'submission',
            $this->submissionid,
            $result + [
                'gradingmethod' => grade_feedback_storage::METHOD_SIMPLE,
                'analysis' => 'The argument is well structured.',
                'feedback' => '<p>Good work.</p>',
                'grade' => 72.0,
            ]
        );
    }

    /**
     * Fire the event a student submitting for grading would.
     *
     * @param bool $editable Whether the submission stays editable, as on every save of an assignment without the submit button.
     */
    private function fire_submitted(bool $editable = false): void {
        \mod_assign\event\assessable_submitted::create([
            'context' => \context_module::instance((int) $this->assign->cmid),
            'courseid' => (int) $this->course->id,
            'userid' => (int) $this->student->id,
            'objectid' => $this->submissionid,
            'other' => ['submission_editable' => $editable],
        ])->trigger();
    }

    /**
     * Custom data of the queued staging task.
     *
     * @return array
     */
    private function queued_staging_data(): array {
        global $DB;

        $task = $DB->get_record('task_adhoc', ['classname' => '\\' . stage_draft_grade::class], '*', MUST_EXIST);
        return json_decode($task->customdata, true);
    }

    public function test_submitting_queues_a_draft_grade_when_the_teacher_asked_for_one(): void {
        global $DB;

        $this->fire_submitted();

        $this->assertSame(1, $DB->count_records('task_adhoc', ['classname' => '\\' . stage_draft_grade::class]));
    }

    public function test_no_draft_is_prepared_when_grading_is_off(): void {
        global $DB;

        set_config('grading_enabled', '0', 'plagiarism_dixeo');

        $this->fire_submitted();

        $this->assertSame(0, $DB->count_records('task_adhoc', ['classname' => '\\' . stage_draft_grade::class]));
    }

    public function test_no_draft_is_prepared_unless_the_activity_opted_in(): void {
        global $DB;

        \local_dixeo\external\service_factory::get_settings_config()->set(
            'plagiarism_dixeo',
            'enable_auto_grading',
            \context_module::instance((int) $this->assign->cmid),
            '0',
            false
        );

        $this->fire_submitted();

        $this->assertSame(0, $DB->count_records('task_adhoc', ['classname' => '\\' . stage_draft_grade::class]));
    }

    public function test_a_stored_draft_never_reaches_the_gradebook(): void {
        global $DB;

        $this->store_draft();

        $this->assertFalse($DB->record_exists('assign_grades', ['assignment' => $this->assign->id]));
        $grades = grade_get_grades(
            (int) $this->course->id,
            'mod',
            'assign',
            (int) $this->assign->id,
            [(int) $this->student->id]
        );
        $this->assertNull($grades->items[0]->grades[(int) $this->student->id]->grade ?? null);
    }

    public function test_the_task_does_nothing_once_draft_grading_is_switched_off(): void {
        \local_dixeo\external\service_factory::get_settings_config()->set(
            'plagiarism_dixeo',
            'enable_auto_grading',
            \context_module::instance((int) $this->assign->cmid),
            '0',
            false
        );

        $task = new stage_draft_grade();
        $task->set_custom_data([
            'cmid' => (int) $this->assign->cmid,
            'courseid' => (int) $this->course->id,
            'userid' => (int) $this->student->id,
            'submissionid' => $this->submissionid,
        ]);

        $sink = $this->redirectEvents();
        ob_start();
        $task->execute();
        ob_end_clean();

        $this->assertSame([], $sink->get_events());
        $this->assertNull(grade_feedback_storage::get_by_context(
            (int) $this->student->id,
            'mod_assign',
            'submission',
            $this->submissionid
        ));
    }

    public function test_a_teacher_sees_the_draft(): void {
        $this->store_draft();
        $this->setUser($this->teacher);

        $result = get_grade_draft::execute((int) $this->assign->cmid, (int) $this->student->id);

        $this->assertTrue($result['hasdraft']);
        $this->assertSame(grade_feedback_storage::METHOD_SIMPLE, $result['gradingmethod']);
        $this->assertEqualsWithDelta(72.0, $result['grade'], 0.001);
        $this->assertStringContainsString('Good work.', $result['feedback']);
    }

    public function test_markup_in_a_draft_is_purified_before_it_reaches_the_grader(): void {
        $this->store_draft([
            'analysis' => '<p>Solid<script>alert(1)</script></p>',
            'feedback' => '<p onclick="alert(2)">Well argued.</p>',
        ]);
        $this->setUser($this->teacher);

        $result = get_grade_draft::execute((int) $this->assign->cmid, (int) $this->student->id);

        $this->assertStringNotContainsString('<script', $result['analysis']);
        $this->assertStringNotContainsString('alert(1)', $result['analysis']);
        $this->assertStringContainsString('Solid', $result['analysis']);
        $this->assertStringNotContainsString('onclick', $result['feedback']);
        $this->assertStringContainsString('Well argued.', $result['feedback']);
    }

    public function test_a_teacher_sees_nothing_when_no_draft_was_prepared(): void {
        $this->setUser($this->teacher);

        $result = get_grade_draft::execute((int) $this->assign->cmid, (int) $this->student->id);

        $this->assertFalse($result['hasdraft']);
        $this->assertSame('', $result['feedback']);
        $this->assertNull($result['grade']);
    }

    public function test_a_student_cannot_read_their_own_draft_grade(): void {
        $this->store_draft();
        $this->setUser($this->student);

        $this->expectException(\required_capability_exception::class);
        get_grade_draft::execute((int) $this->assign->cmid, (int) $this->student->id);
    }

    public function test_a_teacher_from_another_course_cannot_read_the_draft(): void {
        $this->store_draft();
        $othercourse = $this->getDataGenerator()->create_course();
        $outsider = $this->getDataGenerator()->create_and_enrol($othercourse, 'editingteacher');
        $this->setUser($outsider);

        $this->expectException(\moodle_exception::class);
        get_grade_draft::execute((int) $this->assign->cmid, (int) $this->student->id);
    }

    public function test_a_draft_stops_being_offered_once_the_teacher_has_graded(): void {
        global $CFG, $DB;

        require_once($CFG->dirroot . '/mod/assign/locallib.php');

        $this->store_draft();
        $this->setUser($this->teacher);

        $cm = get_coursemodule_from_id('assign', (int) $this->assign->cmid, 0, false, MUST_EXIST);
        $assign = new \assign(\context_module::instance((int) $this->assign->cmid), $cm, $this->course);
        $now = time();
        $gradeid = $DB->insert_record('assign_grades', (object) [
            'assignment' => (int) $this->assign->id,
            'userid' => (int) $this->student->id,
            'timecreated' => $now,
            'timemodified' => $now,
            'grader' => (int) $this->teacher->id,
            'grade' => 65.0,
            'attemptnumber' => 0,
        ]);
        $grade = $DB->get_record('assign_grades', ['id' => $gradeid], '*', MUST_EXIST);

        \mod_assign\event\submission_graded::create_from_grade($assign, $grade)->trigger();

        $stored = grade_feedback_storage::get_by_context(
            (int) $this->student->id,
            'mod_assign',
            'submission',
            $this->submissionid
        );
        $this->assertSame(grade_feedback_storage::STATUS_APPLIED, $stored->status);

        $result = get_grade_draft::execute((int) $this->assign->cmid, (int) $this->student->id);
        $this->assertFalse($result['hasdraft']);
    }

    public function test_applying_a_draft_is_recorded_in_the_log(): void {
        global $CFG, $DB;

        require_once($CFG->dirroot . '/mod/assign/locallib.php');

        $draft = $this->store_draft();
        $this->setUser($this->teacher);

        $cm = get_coursemodule_from_id('assign', (int) $this->assign->cmid, 0, false, MUST_EXIST);
        $assign = new \assign(\context_module::instance((int) $this->assign->cmid), $cm, $this->course);
        $now = time();
        $gradeid = $DB->insert_record('assign_grades', (object) [
            'assignment' => (int) $this->assign->id,
            'userid' => (int) $this->student->id,
            'timecreated' => $now,
            'timemodified' => $now,
            'grader' => (int) $this->teacher->id,
            'grade' => 65.0,
            'attemptnumber' => 0,
        ]);
        $grade = $DB->get_record('assign_grades', ['id' => $gradeid], '*', MUST_EXIST);
        $graded = \mod_assign\event\submission_graded::create_from_grade($assign, $grade);

        // Events are captured rather than dispatched here, so the observer is invoked directly.
        $sink = $this->redirectEvents();
        observer::submission_graded($graded);
        $events = $sink->get_events();

        $this->assertCount(1, $events);
        $this->assertInstanceOf(\plagiarism_dixeo\event\grade_draft_applied::class, $events[0]);
        $this->assertSame((int) $draft->id, (int) $events[0]->objectid);
        $this->assertSame((int) $this->student->id, (int) $events[0]->relateduserid);
    }

    public function test_the_disclaimer_is_prepended_to_applied_feedback(): void {
        $html = grade_applier::add_feedback_disclaimer('<p>Good work.</p>');

        $this->assertStringContainsString(get_string('grading_ai_disclaimer', 'plagiarism_dixeo'), $html);
        $this->assertStringContainsString('Good work.', $html);
    }

    public function test_applying_a_simple_draft_writes_the_gradebook(): void {
        $this->setAdminUser();
        $draft = $this->store_draft();

        $applied = grade_applier::apply(
            (int) $this->assign->cmid,
            (int) $this->student->id,
            $this->submissionid,
            grade_feedback_storage::record_to_result($draft)
        );

        $this->assertTrue($applied);
        $grades = grade_get_grades(
            (int) $this->course->id,
            'mod',
            'assign',
            (int) $this->assign->id,
            [(int) $this->student->id]
        );
        $this->assertEqualsWithDelta(72.0, $grades->items[0]->grades[(int) $this->student->id]->grade, 0.01);
    }

    /**
     * Mock the service so a grading job returns the given simple grade.
     *
     * @param float $grade Grade the model proposes.
     */
    private function mock_grade_job(float $grade): void {
        $mapped = [
            'gradingmethod' => grade_feedback_storage::METHOD_SIMPLE,
            'analysis' => 'Clear structure.',
            'feedback' => '<p>Well argued.</p>',
            'grade' => $grade,
        ];
        $mock = $this->createMock(assign_ux_service::class);
        $mock->method('submit_grade_and_wait')->willReturn(new operation_result(true, 'job-grade', $mapped));
        $mock->method('map_grade_result')->willReturn($mapped);
        service_factory::set_test_assign_ux_service($mock);
    }

    /**
     * Run the staging task as the student, as the observer queues it.
     *
     * @param bool $finalsubmit Whether the task serves a final Submit.
     * @return string Output the task printed.
     */
    private function run_staging_task(bool $finalsubmit = false): string {
        $this->setUser($this->student);
        $task = new stage_draft_grade();
        $data = [
            'cmid' => (int) $this->assign->cmid,
            'courseid' => (int) $this->course->id,
            'userid' => (int) $this->student->id,
            'submissionid' => $this->submissionid,
        ];
        if ($finalsubmit) {
            $data['finalsubmit'] = true;
        }
        $task->set_custom_data($data);
        ob_start();
        try {
            $task->execute();
        } finally {
            $output = ob_get_clean();
            $this->setUser(null);
        }
        return $output;
    }

    /**
     * Switch automatic grading on for the assignment as the given user.
     *
     * @param \stdClass $user User who switches it on.
     */
    private function switch_on_as(\stdClass $user): void {
        $this->setUser($user);
        \local_dixeo\external\service_factory::get_settings_config()->set(
            'plagiarism_dixeo',
            'enable_auto_grading',
            \context_module::instance((int) $this->assign->cmid),
            '0',
            false
        );
        \local_dixeo\external\service_factory::get_settings_config()->set(
            'plagiarism_dixeo',
            'enable_auto_grading',
            \context_module::instance((int) $this->assign->cmid),
            '1',
            false
        );
        $this->setUser(null);
    }

    /**
     * Run queued apply tasks the way cron does, as their recorded user.
     */
    private function run_apply_tasks(): void {
        ob_start();
        $this->runAdhocTasks(apply_draft_grade::class);
        ob_end_clean();
    }

    /**
     * The stored draft for the student's submission.
     *
     * @return \stdClass|null
     */
    private function stored_draft(): ?\stdClass {
        return grade_feedback_storage::get_by_context(
            (int) $this->student->id,
            'mod_assign',
            'submission',
            $this->submissionid
        );
    }

    /**
     * The student's grade row, if any.
     *
     * @return \stdClass|null
     */
    private function assign_grade(): ?\stdClass {
        global $DB;

        return $DB->get_record('assign_grades', [
            'assignment' => (int) $this->assign->id,
            'userid' => (int) $this->student->id,
        ]) ?: null;
    }

    public function test_an_editable_save_queues_a_bounded_draft_grade(): void {
        $this->fire_submitted(true);

        $this->assertArrayNotHasKey('finalsubmit', $this->queued_staging_data());
    }

    public function test_a_final_submit_queues_an_unbounded_draft_grade(): void {
        $this->fire_submitted();

        $this->assertTrue($this->queued_staging_data()['finalsubmit']);
    }

    public function test_a_bounded_draft_grade_sends_nothing_once_the_limit_is_reached(): void {
        global $DB;

        $this->switch_on_as($this->teacher);
        $mock = $this->createMock(assign_ux_service::class);
        $mock->expects($this->once())
            ->method('submit_grade_and_wait')
            ->with(
                (int) $this->course->id,
                (int) $this->assign->cmid,
                (int) $this->student->id,
                $this->isInstanceOf(job_quota::class)
            )
            ->willThrowException(new job_quota_exceeded_exception());
        $mock->expects($this->never())->method('map_grade_result');
        service_factory::set_test_assign_ux_service($mock);

        $output = $this->run_staging_task();

        $this->assertStringContainsString('job limit reached for this student and assignment, no draft grade prepared', $output);
        $this->assertNull($this->stored_draft());
        $this->assertSame(0, $DB->count_records('task_adhoc', ['classname' => '\\' . apply_draft_grade::class]));
        $this->assertNull($this->assign_grade());
    }

    public function test_a_bounded_draft_grade_uses_the_student_quota_for_the_assignment(): void {
        $quotas = [];
        $mapped = [
            'gradingmethod' => grade_feedback_storage::METHOD_SIMPLE,
            'analysis' => 'Clear structure.',
            'feedback' => '<p>Well argued.</p>',
            'grade' => 70.0,
        ];
        $mock = $this->createMock(assign_ux_service::class);
        $mock->method('submit_grade_and_wait')->willReturnCallback(
            function (int $courseid, int $cmid, int $userid, ?job_quota $quota) use (&$quotas, $mapped): operation_result {
                $quotas[] = $quota;
                return new operation_result(true, 'job-grade', $mapped);
            }
        );
        $mock->method('map_grade_result')->willReturn($mapped);
        service_factory::set_test_assign_ux_service($mock);

        $this->run_staging_task();

        $this->assertCount(1, $quotas);
        $this->assertSame(\plagiarism_dixeo\external\assign_access::STUDENT_JOBS_PER_HOUR, $quotas[0]->limit);
        $this->assertSame(HOURSECS, $quotas[0]->windowseconds);
        $this->assertSame(job_quota::SCOPE_MODULE, $quotas[0]->scope);
    }

    public function test_a_final_submit_draft_grade_is_sent_without_a_quota(): void {
        $mapped = [
            'gradingmethod' => grade_feedback_storage::METHOD_SIMPLE,
            'analysis' => 'Clear structure.',
            'feedback' => '<p>Well argued.</p>',
            'grade' => 70.0,
        ];
        $mock = $this->createMock(assign_ux_service::class);
        $mock->expects($this->once())
            ->method('submit_grade_and_wait')
            ->with($this->anything(), $this->anything(), $this->anything(), $this->isNull())
            ->willReturn(new operation_result(true, 'job-grade', $mapped));
        $mock->method('map_grade_result')->willReturn($mapped);
        service_factory::set_test_assign_ux_service($mock);

        $this->run_staging_task(true);

        $this->assertSame(grade_feedback_storage::STATUS_DRAFT, $this->stored_draft()->status);
    }

    public function test_a_draft_is_staged_with_grading_on_and_feedback_off(): void {
        global $DB;

        set_config('assignment_feedback_enabled', '0', 'plagiarism_dixeo');
        $this->fire_submitted();
        $this->assertSame(1, $DB->count_records('task_adhoc', ['classname' => '\\' . stage_draft_grade::class]));

        $this->mock_grade_job(81.0);
        $this->run_staging_task();

        $this->assertSame(grade_feedback_storage::STATUS_DRAFT, $this->stored_draft()->status);
    }

    public function test_nothing_is_staged_when_grading_is_off(): void {
        set_config('grading_enabled', '0', 'plagiarism_dixeo');

        $this->mock_grade_job(81.0);
        $this->run_staging_task();

        $this->assertNull($this->stored_draft());
    }

    public function test_without_a_recorded_teacher_only_a_draft_is_kept(): void {
        global $DB;

        $this->mock_grade_job(81.0);
        $this->run_staging_task();

        $this->assertSame(grade_feedback_storage::STATUS_DRAFT, $this->stored_draft()->status);
        $this->assertSame(0, $DB->count_records('task_adhoc', ['classname' => '\\' . apply_draft_grade::class]));
        $this->assertNull($this->assign_grade());
    }

    public function test_the_recorded_teacher_is_the_grader_of_the_automatic_grade(): void {
        global $DB;

        $this->switch_on_as($this->teacher);
        $this->mock_grade_job(81.0);
        $this->run_staging_task();

        $task = $DB->get_record('task_adhoc', ['classname' => '\\' . apply_draft_grade::class], '*', MUST_EXIST);
        $this->assertSame((int) $this->teacher->id, (int) $task->userid);

        $this->run_apply_tasks();

        $grade = $this->assign_grade();
        $this->assertNotNull($grade);
        $this->assertSame((int) $this->teacher->id, (int) $grade->grader);
        $this->assertEqualsWithDelta(81.0, (float) $grade->grade, 0.01);
        $this->assertSame(grade_feedback_storage::STATUS_APPLIED, $this->stored_draft()->status);
    }

    public function test_a_recorded_teacher_who_cannot_grade_gets_a_draft_only(): void {
        global $DB;

        $this->switch_on_as($this->teacher);
        $role = $DB->get_field('role', 'id', ['shortname' => 'editingteacher'], MUST_EXIST);
        assign_capability(
            'mod/assign:grade',
            CAP_PROHIBIT,
            $role,
            \context_module::instance((int) $this->assign->cmid)->id,
            true
        );
        $this->mock_grade_job(81.0);
        $this->run_staging_task();

        $this->assertSame(0, grade_applier::resolve_grader_id((int) $this->assign->cmid));
        $this->assertSame(0, $DB->count_records('task_adhoc', ['classname' => '\\' . apply_draft_grade::class]));
        $this->assertSame(grade_feedback_storage::STATUS_DRAFT, $this->stored_draft()->status);
        $this->assertNull($this->assign_grade());
    }

    public function test_a_suspended_recorded_teacher_gets_a_draft_only(): void {
        global $DB;

        $this->switch_on_as($this->teacher);
        $DB->set_field('user', 'suspended', 1, ['id' => $this->teacher->id]);
        $this->mock_grade_job(81.0);
        $this->run_staging_task();

        $this->assertSame(0, grade_applier::resolve_grader_id((int) $this->assign->cmid));
        $this->assertSame(grade_feedback_storage::STATUS_DRAFT, $this->stored_draft()->status);
        $this->assertNull($this->assign_grade());
    }

    public function test_a_task_queued_for_a_former_teacher_writes_nothing(): void {
        $this->switch_on_as($this->teacher);
        $this->mock_grade_job(81.0);
        $this->run_staging_task();
        $other = $this->getDataGenerator()->create_and_enrol($this->course, 'editingteacher');
        $this->switch_on_as($other);

        $this->run_apply_tasks();

        $this->assertSame(grade_feedback_storage::STATUS_DRAFT, $this->stored_draft()->status);
        $this->assertNull($this->assign_grade());
    }

    public function test_a_draft_older_than_the_submission_is_not_applied(): void {
        global $DB;

        $this->switch_on_as($this->teacher);
        $this->mock_grade_job(81.0);
        $this->run_staging_task();
        $DB->set_field('assign_submission', 'timemodified', time() + 60, ['id' => $this->submissionid]);

        $this->run_apply_tasks();

        $this->assertSame(grade_feedback_storage::STATUS_DRAFT, $this->stored_draft()->status);
        $this->assertNull($this->assign_grade());
    }

    public function test_the_applier_refuses_a_user_who_cannot_grade(): void {
        $draft = $this->store_draft();
        $this->setUser($this->student);

        $applied = grade_applier::apply(
            (int) $this->assign->cmid,
            (int) $this->student->id,
            $this->submissionid,
            grade_feedback_storage::record_to_result($draft)
        );

        $this->assertFalse($applied);
        $this->assertNull($this->assign_grade());
    }

    public function test_a_proposal_that_does_not_fit_the_assignment_writes_nothing(): void {
        global $DB;

        $this->switch_on_as($this->teacher);
        $service = $this->getMockBuilder(assign_ux_service::class)
            ->onlyMethods(['submit_grade_and_wait'])
            ->getMock();
        $service->expects($this->once())
            ->method('submit_grade_and_wait')
            ->willReturn(new operation_result(true, 'job-grade', ['grade' => 150, 'feedback' => 'Too high']));
        service_factory::set_test_assign_ux_service($service);

        $this->run_staging_task();

        $this->assertNull($this->stored_draft());
        $this->assertSame(0, $DB->count_records('task_adhoc', ['classname' => '\\' . apply_draft_grade::class]));
        $this->assertNull($this->assign_grade());
    }
}
