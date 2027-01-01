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
use local_gradinglib\ai\content_source;
use local_gradinglib\ai\form;
use local_gradinglib\ai\llm_backend;
use moodle_exception;

/**
 * Base of the AI assistant's web services: access checks, and objects they share.
 *
 * A grading method extends {@see ai_sources}, {@see ai_turn} and {@see ai_apply} with empty classes of the same names in
 * \gradingform_<method>\external, and registers them as gradingform_<method>_ai_sources and so on. The method is taken
 * from the namespace of the class, so a web service can only be used for the forms of its own method.
 *
 * @package    local_gradinglib
 * @copyright  2026 Marcus Green
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
abstract class ai_service extends external_api {
    /**
     * The grading method the web service belongs to.
     *
     * @return string such as gradingform_example
     */
    protected static function component(): string {
        return strtok(static::class, '\\');
    }

    /**
     * Loads the grading area and checks that the user may use the assistant on it.
     *
     * @param int $areaid
     * @return array [form, \context]
     */
    protected static function require_area_access(int $areaid): array {
        global $CFG;
        require_once($CFG->dirroot . '/grade/grading/lib.php');
        $component = self::component();
        $manager = get_grading_manager($areaid);
        $context = $manager->get_context();
        self::validate_context($context);
        if (!form::enabled($component)) {
            throw new moodle_exception('aidisabled', 'local_gradinglib');
        }
        require_capability('moodle/grade:managegradingforms', $context);
        require_capability(form::capability($component), $context);
        $class = "\\$component\\local\\ai_form";
        return [new $class($manager->get_controller(substr($component, strlen('gradingform_')))), $context];
    }

    /**
     * The backend for the area's context.
     *
     * @param \context $context
     * @return llm_backend
     */
    protected static function backend(\context $context): llm_backend {
        return new llm_backend($context->id, self::component());
    }

    /**
     * Whether the user has accepted the AI policy, which only core AI requires.
     *
     * @param llm_backend $backend
     * @return bool
     */
    protected static function policy_accepted(llm_backend $backend): bool {
        global $USER;
        return $backend->get_backend() !== llm_backend::CORE_AI || \core_ai\manager::get_user_policy_status($USER->id);
    }

    /**
     * Fails unless a request can be sent.
     *
     * @param llm_backend $backend
     */
    protected static function require_available(llm_backend $backend): void {
        if (!$backend->is_available()) {
            throw new moodle_exception('aiunavailable', 'local_gradinglib');
        }
        if (!self::policy_accepted($backend)) {
            throw new moodle_exception('aipolicynotaccepted', 'local_gradinglib');
        }
    }

    /**
     * The course content the user may read, for the area's course.
     *
     * @param \context $context
     * @return content_source
     */
    protected static function content_source(\context $context): content_source {
        $coursecontext = $context->get_course_context();
        $cmid = $context->contextlevel == CONTEXT_MODULE ? (int)$context->instanceid : 0;
        return new content_source(get_fast_modinfo($coursecontext->instanceid), $cmid);
    }
}
