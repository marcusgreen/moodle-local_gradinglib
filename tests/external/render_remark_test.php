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

/**
 * Tests for previewing a remark.
 *
 * @package    local_gradinglib
 * @category   test
 * @copyright  2026 Marcus Green
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
#[\PHPUnit\Framework\Attributes\CoversClass(render_remark::class)]
final class render_remark_test extends \advanced_testcase {
    /**
     * Creates an assignment and returns its context id, as a user with the role.
     *
     * @param string $role
     * @return int
     */
    private function setup_context(string $role): int {
        $this->resetAfterTest();
        $course = $this->getDataGenerator()->create_course();
        $assign = $this->getDataGenerator()->create_module('assign', ['course' => $course->id]);
        $this->setUser($this->getDataGenerator()->create_and_enrol($course, $role));
        return \context_module::instance($assign->cmid)->id;
    }

    public function test_a_non_editing_teacher_can_preview(): void {
        $contextid = $this->setup_context('teacher');
        $html = external_api::clean_returnvalue(
            render_remark::execute_returns(),
            render_remark::execute($contextid, '**Good** <script>alert(1)</script>')
        );
        $this->assertStringContainsString('<strong>Good</strong>', $html);
        $this->assertStringNotContainsString('<script', $html);
    }

    public function test_a_student_cannot(): void {
        $contextid = $this->setup_context('student');
        $this->expectException(\required_capability_exception::class);
        render_remark::execute($contextid, 'Text');
    }

    public function test_refuses_a_long_text(): void {
        $contextid = $this->setup_context('teacher');
        $this->expectExceptionMessage(get_string('invalidrequest', 'local_gradinglib'));
        render_remark::execute($contextid, str_repeat('x', render_text::MAX_LENGTH + 1));
    }
}
