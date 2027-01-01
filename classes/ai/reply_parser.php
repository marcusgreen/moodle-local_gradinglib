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

// Backticks here are Markdown code fences around the JSON proposal, not shell commands.
// phpcs:disable moodle.Strings.ForbiddenStrings.Found

use moodle_exception;

/**
 * Splits a model's reply into a message and a proposed grading form.
 *
 * The form is a JSON block, which the grading method checks.
 *
 * @package    local_gradinglib
 * @copyright  2026 Marcus Green
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class reply_parser {
    /**
     * Constructor.
     *
     * @param \Closure $validate function (string $json): array, see {@see form::validate()}
     */
    public function __construct(
        /** @var \Closure checks the proposed form */
        protected readonly \Closure $validate,
    ) {
    }

    /**
     * Parses a reply.
     *
     * @param string $reply
     * @return array ['message' => string, 'proposal' => array|null, 'error' => string|null], where error is set
     *     when the reply holds a form that is not valid
     */
    public function parse(string $reply): array {
        $block = $this->find_block($reply);
        if ($block === null) {
            return ['message' => trim($reply), 'proposal' => null, 'error' => null];
        }
        [$json, $start, $length] = $block;
        $message = trim(substr($reply, 0, $start) . substr($reply, $start + $length));
        try {
            return ['message' => $message, 'proposal' => ($this->validate)($json), 'error' => null];
        } catch (moodle_exception $e) {
            return ['message' => $message, 'proposal' => null, 'error' => $e->getMessage()];
        }
    }

    /**
     * Finds the JSON block: a fenced block, or failing that a reply that is only a JSON object.
     *
     * @param string $reply
     * @return array|null [json, offset of the block in the reply, length of the block]
     */
    protected function find_block(string $reply): ?array {
        if (preg_match('/```(?:json)?\s*(\{.*\})\s*```/is', $reply, $matches, PREG_OFFSET_CAPTURE)) {
            return [$matches[1][0], $matches[0][1], strlen($matches[0][0])];
        }
        $trimmed = trim($reply);
        if (str_starts_with($trimmed, '{') && str_ends_with($trimmed, '}')) {
            return [$trimmed, 0, strlen($reply)];
        }
        return null;
    }
}
