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

namespace local_gradinglib;

/**
 * Checks that the library doesn't know about any grading method.
 *
 * Grading methods depend on the library, never the other way round. The tests may use core's methods.
 *
 * @package    local_gradinglib
 * @category   test
 * @copyright  2026 Marcus Green
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
#[\PHPUnit\Framework\Attributes\CoversNothing]
final class independence_test extends \basic_testcase {
    public function test_code_names_no_grading_method(): void {
        $root = dirname(__DIR__);
        $files = [];
        foreach (['', '/amd/src', '/classes', '/db', '/lang', '/templates'] as $folder) {
            if ($folder === '') {
                $files = array_merge($files, glob("$root/*.php"), glob("$root/*.css"));
            } else if (is_dir($root . $folder)) {
                $iterator = new \RecursiveIteratorIterator(
                    new \RecursiveDirectoryIterator($root . $folder, \FilesystemIterator::SKIP_DOTS)
                );
                foreach ($iterator as $file) {
                    $files[] = $file->getPathname();
                }
            }
        }
        $this->assertGreaterThan(10, count($files));

        $names = array_keys(\core_component::get_plugin_list('gradingform'));
        $pattern = '/gradingform_(' . implode('|', $names) . ')|\b(rubric|guide|matrix|matrixguide|btec)s?\b/i';
        foreach ($files as $file) {
            $found = preg_match($pattern, file_get_contents($file), $match) ? $match[0] : null;
            $this->assertNull($found, substr($file, strlen($root)) . ' names a grading method');
        }
    }
}
