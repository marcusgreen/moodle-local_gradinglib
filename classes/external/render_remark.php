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

namespace local_gradinglib\external;

use core_external\external_api;
use core_external\external_function_parameters;
use core_external\external_value;
use local_gradinglib\text_formatter;
use moodle_exception;

/**
 * Formats a remark that isn't saved yet, so that the marker can check it.
 *
 * @package    local_gradinglib
 * @copyright  2026 Marcus Green
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class render_remark extends external_api {
    /**
     * Parameters.
     *
     * @return external_function_parameters
     */
    public static function execute_parameters(): external_function_parameters {
        return new external_function_parameters([
            'contextid' => new external_value(PARAM_INT, 'Context of the grading form'),
            'remark' => new external_value(PARAM_RAW, 'The remark, as Markdown'),
        ]);
    }

    /**
     * Formats the remark.
     *
     * @param int $contextid
     * @param string $remark
     * @return string HTML
     */
    public static function execute(int $contextid, string $remark): string {
        $params = self::validate_parameters(self::execute_parameters(), compact('contextid', 'remark'));
        $context = \context::instance_by_id($params['contextid']);
        self::validate_context($context);
        // Not the capability to edit forms, which non-editing teachers don't have.
        require_capability('moodle/grade:viewall', $context);
        if (\core_text::strlen($params['remark']) > render_text::MAX_LENGTH) {
            throw new moodle_exception('invalidrequest', 'local_gradinglib');
        }
        return text_formatter::remark_html($params['remark'], $context);
    }

    /**
     * Return structure.
     *
     * @return external_value
     */
    public static function execute_returns(): external_value {
        return new external_value(PARAM_RAW, 'The remark as HTML');
    }
}
