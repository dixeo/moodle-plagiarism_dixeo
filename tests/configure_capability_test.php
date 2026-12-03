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
 * Tests for the capability that guards the assignment features which send work to Dixeo.
 *
 * @package    plagiarism_dixeo
 * @category   test
 * @copyright  2026 Dixeo (contact@dixeo.com)
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

namespace plagiarism_dixeo;

use local_dixeo\external\service_factory;

/**
 * Only a user with plagiarism/dixeo:configure switches the paid assignment features on or off.
 *
 * @covers ::plagiarism_dixeo_dixeo_settings
 * @covers \local_dixeo\settings\config::restore_value
 */
final class configure_capability_test extends \advanced_testcase {
    /** @var string[] Settings that send student work to Dixeo or start paid jobs. */
    private const GUARDED = [
        'assignment_feedback_enabled',
        'authorship_enabled',
        'verification_test',
        'grading_enabled',
        'enable_auto_grading',
    ];

    /** @var \stdClass Course. */
    private \stdClass $course;

    /** @var \context_module Assignment context. */
    private \context_module $context;

    /** @var \stdClass Editing teacher. */
    private \stdClass $teacher;

    protected function setUp(): void {
        global $CFG;

        parent::setUp();
        $this->resetAfterTest();

        $CFG->enableplagiarism = 1;
        foreach (['assignment_feedback_enabled', 'authorship_enabled', 'verification_test', 'grading_enabled'] as $name) {
            set_config($name, 1, 'plagiarism_dixeo');
        }

        $this->course = $this->getDataGenerator()->create_course();
        $assign = $this->getDataGenerator()->create_module('assign', ['course' => $this->course->id]);
        $this->context = \context_module::instance((int) $assign->cmid);
        $this->teacher = $this->getDataGenerator()->create_and_enrol($this->course, 'editingteacher');
    }

    /**
     * Guarded setting keys.
     *
     * @return array
     */
    public static function guarded_setting_provider(): array {
        $cases = [];
        foreach (self::GUARDED as $name) {
            $cases[$name] = [$name];
        }
        return $cases;
    }

    /**
     * Prohibit plagiarism/dixeo:configure for editing teachers.
     *
     * @param \context|null $context Context of the override; the assignment when null.
     */
    private function prohibit_configure(?\context $context = null): void {
        global $DB;

        $roleid = (int) $DB->get_field('role', 'id', ['shortname' => 'editingteacher'], MUST_EXIST);
        assign_capability('plagiarism/dixeo:configure', CAP_PROHIBIT, $roleid, ($context ?? $this->context)->id, true);
        accesslib_clear_all_caches_for_unit_testing();
    }

    /**
     * The settings row with the given key.
     *
     * @param array $rows Rows from get_layers().
     * @param string $name Setting key.
     * @return array
     */
    private function row_named(array $rows, string $name): array {
        foreach ($rows as $row) {
            if ($row['name'] === $name) {
                return $row;
            }
        }
        $this->fail("Setting {$name} was not returned.");
    }

    /**
     * Stored activity value of a setting, or false when none is stored.
     *
     * @param string $name Setting key.
     * @return string|false
     */
    private function stored_value(string $name) {
        global $DB;

        return $DB->get_field('local_dixeo_setting', 'value', [
            'contextid' => $this->context->id,
            'component' => 'plagiarism_dixeo',
            'name' => $name,
        ]);
    }

    /**
     * A course editor without the capability cannot write a guarded setting.
     *
     * @dataProvider guarded_setting_provider
     * @param string $name Setting key.
     */
    public function test_a_guarded_setting_is_refused_without_the_capability(string $name): void {
        $this->prohibit_configure();
        $this->setUser($this->teacher);
        $this->assertTrue(has_capability('moodle/course:update', $this->context));
        $this->assertFalse(has_capability('plagiarism/dixeo:configure', $this->context));
        $before = $this->stored_value($name);

        try {
            service_factory::get_settings_config()->set('plagiarism_dixeo', $name, $this->context, '0');
            $this->fail('The write must be refused without plagiarism/dixeo:configure.');
        } catch (\required_capability_exception $e) {
            $this->assertStringContainsString(get_string('dixeo:configure', 'plagiarism_dixeo'), $e->getMessage());
        }
        $this->assertSame($before, $this->stored_value($name));
    }

    /**
     * A course editor with the capability writes a guarded setting.
     *
     * @dataProvider guarded_setting_provider
     * @param string $name Setting key.
     */
    public function test_a_guarded_setting_is_written_with_the_capability(string $name): void {
        $this->setUser($this->teacher);
        $this->assertTrue(has_capability('plagiarism/dixeo:configure', $this->context));
        $value = $this->stored_value($name) === '1' ? '0' : '1';
        if ($name === 'enable_auto_grading') {
            $value = '1';
        }

        service_factory::get_settings_config()->set('plagiarism_dixeo', $name, $this->context, $value);

        $this->assertSame($value, service_factory::get_settings_config()
            ->get('plagiarism_dixeo', $name, $this->context)->get_value());
    }

    public function test_guarded_rows_are_read_only_without_the_capability(): void {
        $this->prohibit_configure();
        $this->setUser($this->teacher);

        $rows = service_factory::get_settings_config()->get_layers($this->context);

        foreach (self::GUARDED as $name) {
            $this->assertTrue($this->row_named($rows, $name)['readonly'], $name);
        }
        foreach (['authorship_threshold', 'show_initial_score', 'show_test_score', 'show_final_score'] as $name) {
            $this->assertFalse($this->row_named($rows, $name)['readonly'], $name);
        }
    }

    public function test_guarded_rows_are_editable_with_the_capability(): void {
        $this->setUser($this->teacher);

        $rows = service_factory::get_settings_config()->get_layers($this->context);

        foreach (self::GUARDED as $name) {
            $this->assertFalse($this->row_named($rows, $name)['readonly'], $name);
        }
    }

    public function test_a_restored_guarded_value_is_refused_for_a_restorer_without_the_capability(): void {
        global $DB;

        $this->prohibit_configure();
        $DB->delete_records('local_dixeo_setting', ['contextid' => $this->context->id]);
        $config = service_factory::get_settings_config();

        $restored = $config->restore_value(
            'plagiarism_dixeo',
            'authorship_enabled',
            $this->context,
            '1',
            (int) $this->teacher->id
        );

        $this->assertFalse($restored);
        $this->assertNotSame(
            \local_dixeo\settings\resolver::LAYER_ACTIVITY,
            $config->get('plagiarism_dixeo', 'authorship_enabled', $this->context)->get_source()
        );
    }

    public function test_a_restored_guarded_value_is_stored_for_a_restorer_with_the_capability(): void {
        global $DB;

        $DB->delete_records('local_dixeo_setting', ['contextid' => $this->context->id]);
        set_config('authorship_enabled', 0, 'plagiarism_dixeo');
        $config = service_factory::get_settings_config();

        $restored = $config->restore_value(
            'plagiarism_dixeo',
            'authorship_enabled',
            $this->context,
            '1',
            (int) $this->teacher->id
        );

        $resolved = $config->get('plagiarism_dixeo', 'authorship_enabled', $this->context);
        $this->assertTrue($restored);
        $this->assertSame(\local_dixeo\settings\resolver::LAYER_ACTIVITY, $resolved->get_source());
        $this->assertSame('1', $resolved->get_value());
    }

    public function test_duplicating_without_the_capability_drops_the_guarded_values(): void {
        $this->prohibit_configure(\context_course::instance($this->course->id));
        $newcontext = $this->duplicate_assignment_as_teacher();
        $config = service_factory::get_settings_config();

        foreach (self::GUARDED as $name) {
            $this->assertNotSame(
                \local_dixeo\settings\resolver::LAYER_ACTIVITY,
                $config->get('plagiarism_dixeo', $name, $newcontext)->get_source(),
                $name
            );
        }
        $this->assert_unguarded_values_copied($newcontext);
    }

    public function test_duplicating_with_the_capability_copies_every_value(): void {
        $newcontext = $this->duplicate_assignment_as_teacher();
        $config = service_factory::get_settings_config();

        foreach (self::GUARDED as $name) {
            $resolved = $config->get('plagiarism_dixeo', $name, $newcontext);
            $this->assertSame(\local_dixeo\settings\resolver::LAYER_ACTIVITY, $resolved->get_source(), $name);
            $this->assertSame('1', $resolved->get_value(), $name);
        }
        $this->assert_unguarded_values_copied($newcontext);
    }

    /**
     * Switch every Dixeo feature on for the assignment only, then duplicate it as the teacher.
     *
     * The Dixeo-level values are Off, so a value that resolves at the activity layer of the copy
     * came from the original assignment.
     *
     * @return \context_module Context of the copy.
     */
    private function duplicate_assignment_as_teacher(): \context_module {
        global $CFG;

        require_once($CFG->dirroot . '/course/lib.php');
        foreach (['assignment_feedback_enabled', 'authorship_enabled', 'verification_test', 'grading_enabled'] as $name) {
            set_config($name, 0, 'plagiarism_dixeo');
        }
        $config = service_factory::get_settings_config();
        foreach (self::GUARDED as $name) {
            $config->set('plagiarism_dixeo', $name, $this->context, '1', false);
        }
        $config->set('plagiarism_dixeo', 'authorship_threshold', $this->context, '40', false);
        foreach (['show_initial_score', 'show_test_score', 'show_final_score'] as $name) {
            $config->set('plagiarism_dixeo', $name, $this->context, \plagiarism_plugin_dixeo::VISIBILITY_HIDE, false);
        }

        $this->setUser($this->teacher);
        $cmid = (int) $this->context->instanceid;
        if (method_exists(\core_courseformat\local\cmactions::class, 'duplicate')) {
            // Moodle 5.2 and later duplicate through the format actions.
            $newcm = \core_courseformat\formatactions::cm($this->course)->duplicate($cmid);
        } else {
            $newcm = duplicate_module($this->course, get_coursemodule_from_id('assign', $cmid, 0, false, MUST_EXIST));
        }
        $this->assertNotEmpty($newcm);

        return \context_module::instance((int) $newcm->id);
    }

    /**
     * Assert that the threshold and visibility values of the original reached the copy.
     *
     * @param \context_module $newcontext Context of the copy.
     */
    private function assert_unguarded_values_copied(\context_module $newcontext): void {
        $config = service_factory::get_settings_config();
        $threshold = $config->get('plagiarism_dixeo', 'authorship_threshold', $newcontext);
        $this->assertSame(\local_dixeo\settings\resolver::LAYER_ACTIVITY, $threshold->get_source());
        $this->assertSame('40', $threshold->get_value());
        foreach (['show_initial_score', 'show_test_score', 'show_final_score'] as $name) {
            $resolved = $config->get('plagiarism_dixeo', $name, $newcontext);
            $this->assertSame(\local_dixeo\settings\resolver::LAYER_ACTIVITY, $resolved->get_source(), $name);
            $this->assertSame(\plagiarism_plugin_dixeo::VISIBILITY_HIDE, $resolved->get_value(), $name);
        }
    }

    public function test_trusted_writes_do_not_need_the_capability(): void {
        global $DB;

        $this->prohibit_configure();
        $this->setUser($this->teacher);
        $config = service_factory::get_settings_config();

        $DB->delete_records('local_dixeo_setting', ['contextid' => $this->context->id]);
        $config->copy_activity_defaults($this->context);
        $this->assertSame('1', $this->stored_value('authorship_enabled'));

        $config->restore_value('plagiarism_dixeo', 'grading_enabled', $this->context, '0');
        $this->assertSame('0', $config->get('plagiarism_dixeo', 'grading_enabled', $this->context)->get_value());
    }
}
