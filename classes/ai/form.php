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

namespace local_gradinglib\ai;

use gradingform_controller;

/**
 * What the AI assistant has to know about the grading forms of one grading method.
 *
 * A method with the assistant extends this class as \gradingform_<method>\local\ai_form, where the web services look for it.
 * A proposal is an array with at least 'name', 'description' and 'criteria'. The rest is up to the method.
 *
 * @package    local_gradinglib
 * @copyright  2026 Marcus Green
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
abstract class form {
    /**
     * Constructor.
     *
     * @param gradingform_controller $controller controller of the grading area
     */
    public function __construct(
        /** @var gradingform_controller controller of the grading area */
        protected readonly gradingform_controller $controller,
    ) {
    }

    /**
     * Whether the assistant is turned on for a grading method. It is off until an administrator turns on the method's
     * setting "enableai", because it sends course content to the site's AI provider.
     *
     * @param string $component such as gradingform_example
     * @return bool
     */
    public static function enabled(string $component): bool {
        return !empty(get_config($component, 'enableai'));
    }

    /**
     * Whether the current user may use the assistant of a grading method.
     *
     * @param string $component such as gradingform_example, which has the capability gradingform/example:useaiassistant
     * @param \context $context
     * @return bool
     */
    public static function can_use(string $component, \context $context): bool {
        return self::enabled($component) && has_capability(self::capability($component), $context);
    }

    /**
     * The capability to use the assistant of a grading method.
     *
     * @param string $component
     * @return string
     */
    public static function capability(string $component): string {
        return 'gradingform/' . substr($component, strlen('gradingform_')) . ':useaiassistant';
    }

    /**
     * Returns the builder of prompts, which has the method's instructions to the AI.
     *
     * @return prompt_builder
     */
    abstract public function prompt_builder(): prompt_builder;

    /**
     * Checks a proposal from the AI or the browser, and leaves out whatever the AI may not set.
     *
     * @param string $json
     * @return array the proposal
     * @throws \moodle_exception if it is not valid. The message is shown to the teacher and sent to the AI.
     */
    abstract public function validate(string $json): array;

    /**
     * The saved form, as a proposal.
     *
     * @return array|null null when there is none
     */
    abstract public function saved(): ?array;

    /**
     * Whether a proposal may replace the saved form.
     *
     * @return bool
     */
    abstract public function can_apply(): bool;

    /**
     * Saves a proposal as a draft, in place of the saved form.
     *
     * @param array $proposal result of {@see validate()}
     * @throws \moodle_exception if the form can't be replaced
     */
    abstract public function apply(array $proposal): void;

    /**
     * Renders a proposal as the form would be previewed.
     *
     * @param array $proposal result of {@see validate()}
     * @return string HTML
     */
    abstract public function preview(array $proposal): string;

    /**
     * The page to continue editing on.
     *
     * @return \moodle_url
     */
    abstract public function edit_url(): \moodle_url;

    /**
     * Help for the field for instructions, with examples that suit the method.
     *
     * @return string plain text
     */
    abstract public function instruction_help(): string;

    /**
     * What is replaced when a proposal is applied, for the confirmation.
     *
     * @return string plain text
     */
    abstract public function apply_warning(): string;
}
