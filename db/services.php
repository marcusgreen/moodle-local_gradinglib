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
 * Web services of the grading library.
 *
 * @package    local_gradinglib
 * @copyright  2026 Marcus Green
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$functions = [
    'local_gradinglib_render_remark' => [
        'classname' => 'local_gradinglib\\external\\render_remark',
        'description' => 'Format a remark as Markdown, so that the marker can check it before saving.',
        'type' => 'read',
        'ajax' => true,
        'capabilities' => 'moodle/grade:viewall',
    ],
    'local_gradinglib_render_text' => [
        'classname' => 'local_gradinglib\\external\\render_text',
        'description' => 'Render criterion and level texts as Markdown for the grading form editor.',
        'type' => 'read',
        'ajax' => true,
        'capabilities' => 'moodle/grade:managegradingforms',
    ],
];
