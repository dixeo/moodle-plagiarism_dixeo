<?php
// This file is part of Moodle - http://moodle.org/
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
// along with Moodle.  If not, see <http://www.gnu.org/licenses/>.

/**
 * Web service definitions for the Dixeo plagiarism plugin.
 *
 * @package    plagiarism_dixeo
 * @copyright  2026 Dixeo (contact@dixeo.com)
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$functions = [
    'plagiarism_dixeo_mod_assign_pre_submission' => [
        'classname'     => 'plagiarism_dixeo\external\mod_assign_pre_submission',
        'methodname'    => 'execute',
        'classpath'     => '',
        'description'   => 'Get feedback on an assignment submission before submitting (student Analyze).',
        'type'          => 'write',
        'ajax'          => true,
        'capabilities'  => 'plagiarism/dixeo:mod_assign_pre_submission',
        'loginrequired' => true,
    ],
    'plagiarism_dixeo_mod_assign_grade_submission' => [
        'classname'     => 'plagiarism_dixeo\external\mod_assign_grade_submission',
        'methodname'    => 'execute',
        'classpath'     => '',
        'description'   => 'Grade an assignment submission with AI to help the teacher (grader view). Teachers only.',
        'type'          => 'write',
        'ajax'          => true,
        'capabilities'  => 'plagiarism/dixeo:mod_assign_grade_submission',
        'loginrequired' => true,
    ],
    'plagiarism_dixeo_check_authorship' => [
        'classname'     => 'plagiarism_dixeo\external\check_authorship',
        'methodname'    => 'execute',
        'classpath'     => '',
        'description'   => 'Check authorship of submission text; returns any verification quiz record to sit.',
        'type'          => 'write',
        'ajax'          => true,
        'capabilities'  => 'plagiarism/dixeo:mod_assign_pre_submission',
        'loginrequired' => true,
    ],
    'plagiarism_dixeo_verify_authorship' => [
        'classname'     => 'plagiarism_dixeo\external\verify_authorship',
        'methodname'    => 'execute',
        'classpath'     => '',
        'description'   => 'Submit authorship quiz responses and save final confidence.',
        'type'          => 'write',
        'ajax'          => true,
        'capabilities'  => 'plagiarism/dixeo:mod_assign_pre_submission',
        'loginrequired' => true,
    ],
    'plagiarism_dixeo_get_grade_draft' => [
        'classname'     => 'plagiarism_dixeo\external\get_grade_draft',
        'methodname'    => 'execute',
        'classpath'     => '',
        'description'   => 'Read the AI draft grade waiting for a teacher to review.',
        'type'          => 'read',
        'ajax'          => true,
        'capabilities'  => 'plagiarism/dixeo:mod_assign_grade_submission',
        'loginrequired' => true,
    ],
    'plagiarism_dixeo_start_verification' => [
        'classname'     => 'plagiarism_dixeo\external\start_verification',
        'methodname'    => 'execute',
        'classpath'     => '',
        'description'   => 'Start or resume the authorship verification quiz and its server-side clock.',
        'type'          => 'write',
        'ajax'          => true,
        'capabilities'  => 'plagiarism/dixeo:mod_assign_pre_submission',
        'loginrequired' => true,
    ],
    'plagiarism_dixeo_get_verification_quiz' => [
        'classname'     => 'plagiarism_dixeo\external\get_verification_quiz',
        'methodname'    => 'execute',
        'classpath'     => '',
        'description'   => 'Fetch the authorship verification quiz, saved answers and time remaining.',
        'type'          => 'read',
        'ajax'          => true,
        'capabilities'  => 'plagiarism/dixeo:mod_assign_pre_submission',
        'loginrequired' => true,
    ],
    'plagiarism_dixeo_save_verification_progress' => [
        'classname'     => 'plagiarism_dixeo\external\save_verification_progress',
        'methodname'    => 'execute',
        'classpath'     => '',
        'description'   => 'Save answers and per-question times while the verification quiz is under way.',
        'type'          => 'write',
        'ajax'          => true,
        'capabilities'  => 'plagiarism/dixeo:mod_assign_pre_submission',
        'loginrequired' => true,
    ],
    'plagiarism_dixeo_get_assign_job_status' => [
        'classname'     => 'plagiarism_dixeo\external\get_assign_job_status',
        'methodname'    => 'execute',
        'classpath'     => '',
        'description'   => 'Poll assign UX review or grade job status with module-scoped capabilities.',
        'type'          => 'read',
        'ajax'          => true,
        'capabilities'  => 'plagiarism/dixeo:mod_assign_pre_submission, plagiarism/dixeo:mod_assign_grade_submission',
        'loginrequired' => true,
    ],
];
