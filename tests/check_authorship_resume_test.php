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
 * Tests that check_authorship resumes an open quiz instead of starting another.
 *
 * @package    plagiarism_dixeo
 * @category   test
 * @copyright  2026 Dixeo (contact@dixeo.com)
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

namespace plagiarism_dixeo;

use local_dixeo\external\service_factory;
use local_dixeo\service\assign_ux_service;
use plagiarism_dixeo\authorship\author_storage;
use plagiarism_dixeo\authorship\authorship;
use plagiarism_dixeo\external\check_authorship;

defined('MOODLE_INTERNAL') || die();

global $CFG;
require_once($CFG->dirroot . '/plagiarism/dixeo/lib.php');
require_once($CFG->dirroot . '/plagiarism/dixeo/tests/fixtures/race_lock_factory.php');

/**
 * An in-progress verification must come back as the same record, without a new API job.
 *
 * @covers \plagiarism_dixeo\external\check_authorship
 * @covers \plagiarism_dixeo\authorship\authorship::is_resumable_record
 */
final class check_authorship_resume_test extends \advanced_testcase {
    protected function setUp(): void {
        parent::setUp();
        $this->resetAfterTest();
        $this->getDataGenerator()->get_plugin_generator('local_dixeo')->enable_dixeo();
    }

    protected function tearDown(): void {
        \plagiarism_dixeo\tests\race_lock_factory::before_lock(null, null);
        service_factory::reset();
        parent::tearDown();
    }

    /**
     * Build a student, an assignment, a submission and an open authorship quiz.
     *
     * @param string $status Authorship status to store.
     * @return array{assign: \stdClass, student: \stdClass, record: \stdClass}
     */
    private function seed_open_quiz(string $status): array {
        global $CFG, $DB;

        $this->resetAfterTest(true);

        $CFG->enableplagiarism = 1;
        set_config('assignment_feedback_enabled', 1, 'plagiarism_dixeo');
        set_config('grading_enabled', 1, 'plagiarism_dixeo');
        set_config('authorship_enabled', 1, 'plagiarism_dixeo');

        $course = $this->getDataGenerator()->create_course();
        $assign = $this->getDataGenerator()->create_module('assign', [
            'course' => $course->id,
            'assignsubmission_onlinetext_enabled' => 1,
        ]);
        $student = $this->getDataGenerator()->create_and_enrol($course, 'student');

        $now = time();
        $submissionid = (int) $DB->insert_record('assign_submission', (object) [
            'assignment' => $assign->id,
            'userid' => $student->id,
            'timecreated' => $now,
            'timemodified' => $now,
            'status' => 'draft',
            'groupid' => 0,
            'attemptnumber' => 0,
            'latest' => 1,
        ]);

        $record = author_storage::create_record(
            (int) $student->id,
            'mod_assign',
            'submission',
            $submissionid,
            [
                'initial_confidence' => 42.0,
                'quiz_data' => [
                    'questions' => [
                        ['id' => 'q0', 'type' => authorship::QUESTION_TYPE_TRUE_FALSE, 'text' => 'Resume?'],
                    ],
                ],
            ]
        );
        author_storage::update_record((int) $record->id, [
            'status' => $status,
            'quiz_responses' => ['q0' => '1'],
            'response_timings' => [
                'started_at' => $now,
                'expires_at' => $now + 180,
                'current_index' => 0,
                'reported' => [],
            ],
        ]);

        return [
            'assign' => $assign,
            'student' => $student,
            'record' => author_storage::get_record((int) $record->id),
        ];
    }

    public function test_check_authorship_returns_the_open_quiz_without_calling_the_api(): void {
        $seed = $this->seed_open_quiz(author_storage::STATUS_VERIFICATION_IN_PROGRESS);
        $this->setUser($seed['student']);

        $mock = $this->createMock(assign_ux_service::class);
        $mock->expects($this->never())->method('submit_authorship_and_wait');
        service_factory::set_test_assign_ux_service($mock);

        $result = $this->cleaned_check_result((int) $seed['assign']->cmid);

        $this->assertSame((int) $seed['record']->id, $result['record_id']);
        $this->assertArrayNotHasKey('score', $result);
        $this->assertArrayNotHasKey('threshold', $result);
        $this->assertSame('completed', $result['status']);
        $this->assertArrayNotHasKey('quiz_html', $result);
        $this->assertStringNotContainsString('Resume?', json_encode($result));

        $stored = author_storage::get_record((int) $seed['record']->id);
        $this->assertNotNull($stored);
        $this->assertSame(author_storage::STATUS_VERIFICATION_IN_PROGRESS, $stored->status);
        $this->assertSame(['q0' => '1'], json_decode($stored->quiz_responses, true));
    }

    public function test_a_quiz_that_has_not_been_started_is_also_resumed(): void {
        $seed = $this->seed_open_quiz(author_storage::STATUS_VERIFICATION_REQUIRED);
        $this->setUser($seed['student']);

        $mock = $this->createMock(assign_ux_service::class);
        $mock->expects($this->never())->method('submit_authorship_and_wait');
        service_factory::set_test_assign_ux_service($mock);

        $result = check_authorship::execute('mod_assign', 'submission', (int) $seed['assign']->cmid);

        $this->assertSame((int) $seed['record']->id, $result['record_id']);
        $this->assertStringNotContainsString('Resume?', json_encode($result));
    }

    public function test_a_result_settled_before_the_lock_is_returned_without_a_new_check(): void {
        global $CFG;

        $seed = $this->seed_open_quiz(author_storage::STATUS_FAILED);
        $this->setUser($seed['student']);
        $mock = $this->createMock(assign_ux_service::class);
        $mock->expects($this->never())->method('submit_authorship_and_wait');
        service_factory::set_test_assign_ux_service($mock);

        // Another session stores a final result between this request's start and its lock.
        $CFG->lock_factory = '\\' . \plagiarism_dixeo\tests\race_lock_factory::class;
        \plagiarism_dixeo\tests\race_lock_factory::before_lock(
            'authorship_submission_' . (int) $seed['record']->itemid,
            fn() => author_storage::update_record((int) $seed['record']->id, [
                'status' => author_storage::STATUS_COMPLETE,
                'final_confidence' => 64.0,
            ])
        );

        $result = $this->cleaned_check_result((int) $seed['assign']->cmid);

        $this->assertSame('completed', $result['status']);
        $this->assertArrayNotHasKey('score', $result);
        $this->assertSame(0, $result['record_id']);
        $stored = author_storage::get_record((int) $seed['record']->id);
        $this->assertSame(author_storage::STATUS_COMPLETE, $stored->status);
        $this->assertSame(64.0, (float) $stored->final_confidence);
    }

    public function test_a_settled_result_does_not_return_the_assignment_threshold(): void {
        $seed = $this->seed_open_quiz(author_storage::STATUS_COMPLETE);
        $this->use_assignment_threshold((int) $seed['assign']->cmid, '40', '80');
        $this->setUser($seed['student']);
        $mock = $this->createMock(assign_ux_service::class);
        $mock->expects($this->never())->method('submit_authorship_and_wait');
        service_factory::set_test_assign_ux_service($mock);

        $result = $this->cleaned_check_result((int) $seed['assign']->cmid);

        $this->assertSame('completed', $result['status']);
        $this->assertArrayNotHasKey('threshold', $result);
        $this->assertArrayNotHasKey('score', $result);
    }

    public function test_a_failed_check_does_not_return_the_assignment_threshold(): void {
        $seed = $this->seed_open_quiz(author_storage::STATUS_FAILED);
        $this->use_assignment_threshold((int) $seed['assign']->cmid, '40', '80');
        $this->setUser($seed['student']);
        $mock = $this->createMock(assign_ux_service::class);
        $mock->expects($this->once())
            ->method('submit_authorship_and_wait')
            ->willReturn(\local_dixeo\dto\operation_result::failed('Timed out.'));
        service_factory::set_test_assign_ux_service($mock);

        $result = $this->cleaned_check_result((int) $seed['assign']->cmid);

        $this->assertSame('failed', $result['status']);
        $this->assertArrayNotHasKey('threshold', $result);
        $this->assertArrayNotHasKey('score', $result);
    }

    public function test_a_new_check_returns_no_score_when_the_scores_are_hidden(): void {
        $seed = $this->seed_open_quiz(author_storage::STATUS_FAILED);
        set_config('verification_test', 0, 'plagiarism_dixeo');
        $this->hide_scores((int) $seed['assign']->cmid);
        $this->setUser($seed['student']);
        $mock = $this->createMock(assign_ux_service::class);
        $mock->expects($this->once())
            ->method('submit_authorship_and_wait')
            ->willReturn(new \local_dixeo\dto\operation_result(true, 'job-confidence', ['confidence' => 91.0]));
        $mock->method('map_authorship_result')->willReturn(['confidence' => 91.0, 'explanation' => '']);
        $mock->expects($this->once())
            ->method('apply_authorship_confidence')
            ->willReturn(author_storage::get_record((int) $seed['record']->id));
        service_factory::set_test_assign_ux_service($mock);

        $result = $this->cleaned_check_result((int) $seed['assign']->cmid);

        $this->assertSame('completed', $result['status']);
        $this->assertSame(0, $result['record_id']);
        $this->assertArrayNotHasKey('score', $result);
        $this->assertArrayNotHasKey('threshold', $result);
    }

    public function test_a_resumed_quiz_returns_no_score_when_the_scores_are_hidden(): void {
        $seed = $this->seed_open_quiz(author_storage::STATUS_VERIFICATION_IN_PROGRESS);
        $this->hide_scores((int) $seed['assign']->cmid);
        $this->setUser($seed['student']);
        $mock = $this->createMock(assign_ux_service::class);
        $mock->expects($this->never())->method('submit_authorship_and_wait');
        service_factory::set_test_assign_ux_service($mock);

        $result = $this->cleaned_check_result((int) $seed['assign']->cmid);

        $this->assertSame((int) $seed['record']->id, $result['record_id']);
        $this->assertArrayNotHasKey('score', $result);
        $this->assertArrayNotHasKey('threshold', $result);
    }

    public function test_a_settled_result_returns_no_score_when_the_scores_are_hidden(): void {
        $seed = $this->seed_open_quiz(author_storage::STATUS_COMPLETE);
        author_storage::update_record((int) $seed['record']->id, ['final_confidence' => 64.0]);
        $this->hide_scores((int) $seed['assign']->cmid);
        $this->setUser($seed['student']);
        $mock = $this->createMock(assign_ux_service::class);
        $mock->expects($this->never())->method('submit_authorship_and_wait');
        service_factory::set_test_assign_ux_service($mock);

        $result = $this->cleaned_check_result((int) $seed['assign']->cmid);

        $this->assertSame('completed', $result['status']);
        $this->assertSame(0, $result['record_id']);
        $this->assertArrayNotHasKey('score', $result);
        $this->assertArrayNotHasKey('threshold', $result);
    }

    /**
     * Run check_authorship and clean its result against the declared return structure.
     *
     * @param int $cmid Assignment course module id.
     * @return array
     */
    private function cleaned_check_result(int $cmid): array {
        $result = check_authorship::execute('mod_assign', 'submission', $cmid);
        return \core_external\external_api::clean_returnvalue(check_authorship::execute_returns(), $result);
    }

    /**
     * Hide the initial, verification and final scores from students on the assignment.
     *
     * @param int $cmid Assignment course module id.
     */
    private function hide_scores(int $cmid): void {
        $context = \context_module::instance($cmid);
        foreach ([feature_settings::SHOW_INITIAL, feature_settings::SHOW_TEST, feature_settings::SHOW_FINAL] as $name) {
            service_factory::get_settings_config()->set(
                'plagiarism_dixeo',
                $name,
                $context,
                \plagiarism_plugin_dixeo::VISIBILITY_HIDE,
                false
            );
        }
        \plagiarism_plugin_dixeo::purge_activity_config_cache($cmid);
    }

    /**
     * Store an assignment threshold that differs from the Dixeo default.
     *
     * @param int $cmid Assignment course module id.
     * @param string $assignment Assignment threshold.
     * @param string $dixeo Dixeo default threshold.
     */
    private function use_assignment_threshold(int $cmid, string $assignment, string $dixeo): void {
        set_config('authorship_threshold', $dixeo, 'plagiarism_dixeo');
        service_factory::get_settings_config()->set(
            'plagiarism_dixeo',
            'authorship_threshold',
            \context_module::instance($cmid),
            $assignment,
            false
        );
        \plagiarism_plugin_dixeo::purge_activity_config_cache($cmid);
    }
}
