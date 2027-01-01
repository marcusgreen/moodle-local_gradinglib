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

/**
 * Tests for who may use the AI assistant. The web services are tested in the grading methods.
 *
 * @package    local_gradinglib
 * @category   test
 * @copyright  2026 Marcus Green
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
#[\PHPUnit\Framework\Attributes\CoversClass(form::class)]
final class form_test extends \advanced_testcase {
    public function test_the_assistant_is_off_until_it_is_turned_on(): void {
        $this->resetAfterTest();
        $this->assertFalse(form::enabled('gradingform_example'));
        $this->assertFalse(form::can_use('gradingform_example', \context_system::instance()));
        set_config('enableai', 1, 'gradingform_example');
        $this->assertTrue(form::enabled('gradingform_example'));
        $this->assertFalse(form::enabled('gradingform_other'));
    }

    public function test_capability_belongs_to_the_method(): void {
        $this->assertSame('gradingform/example:useaiassistant', form::capability('gradingform_example'));
    }
}
