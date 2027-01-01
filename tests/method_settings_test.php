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

use core\plugininfo\gradingform;

/**
 * Tests for the settings pages of grading methods.
 *
 * The methods are made up, as no grading method that uses the library has to be installed.
 *
 * @package    local_gradinglib
 * @category   test
 * @copyright  2026 Marcus Green
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
#[\PHPUnit\Framework\Attributes\CoversClass(method_settings::class)]
final class method_settings_test extends \advanced_testcase {
    #[\Override]
    public static function setUpBeforeClass(): void {
        global $CFG;
        require_once($CFG->libdir . '/adminlib.php');
        parent::setUpBeforeClass();
    }

    /**
     * An admin tree with only the Grades category.
     *
     * @return \admin_root
     */
    protected function admin_tree(): \admin_root {
        $admin = new \admin_root(true);
        $admin->add('root', new \admin_category('grades', 'Grades'));
        return $admin;
    }

    /**
     * Sets up a made-up grading method.
     *
     * @param gradingform $method the object to set up
     * @param string $name
     * @param array $dependencies
     * @param string|null $settings code of settings.php, or null for no such file
     * @return gradingform
     */
    protected function method(
        gradingform $method,
        string $name,
        array $dependencies = ['local_gradinglib' => 1],
        ?string $settings = '$settings->add(new admin_setting_configcheckbox("gradingform_$plugininfo->name/colour", "C", "", 1));'
    ): gradingform {
        $method->type = 'gradingform';
        $method->name = $name;
        $method->component = "gradingform_$name";
        $method->displayname = ucfirst($name);
        $method->rootdir = make_request_directory();
        $method->versiondb = $method->versiondisk = 1;
        $method->dependencies = $dependencies;
        if ($settings !== null) {
            file_put_contents("$method->rootdir/settings.php", "<?php\n$settings\n");
        }
        return $method;
    }

    public function test_methods_that_use_the_library_get_a_page(): void {
        $admin = $this->admin_tree();
        $outdated = $this->method(new gradingform(), 'outdated');
        $outdated->versiondb = 0;
        method_settings::add_pages($admin, [
            $this->method(new gradingform(), 'second'),
            $this->method(new gradingform(), 'first'),
            $this->method(new gradingform(), 'other', []),
            $this->method(new gradingform(), 'nosettings', settings: null),
            $this->method(new gradingform(), 'nopage', settings: '$settings = null;'),
            $outdated,
        ]);

        $category = $admin->locate(method_settings::CATEGORY);
        $pages = array_map(fn($page) => $page->name, array_values($category->get_children()));
        $this->assertSame(['gradingformsettingfirst', 'gradingformsettingsecond'], $pages);
        $this->assertSame(['grades', method_settings::CATEGORY], [
            $admin->locate('grades')->name,
            $admin->locate('grades')->get_children()[0]->name,
        ]);
    }

    public function test_values_are_saved_under_the_name_of_the_method(): void {
        $this->resetAfterTest();
        $admin = $this->admin_tree();
        method_settings::add_pages($admin, [$this->method(new gradingform(), 'first')]);

        $settings = (array)$admin->locate(method_settings::section('first'))->settings;
        $this->assertCount(1, $settings);
        $setting = reset($settings);
        $this->assertSame('', $setting->write_setting('1'));
        $this->assertSame('1', get_config('gradingform_first', 'colour'));
        $this->assertFalse(get_config('local_gradinglib', 'colour'));
    }

    public function test_nothing_is_added_when_core_loads_the_settings(): void {
        $admin = $this->admin_tree();
        $method = new class extends gradingform {
            #[\Override]
            public function load_settings(\part_of_admin_tree $adminroot, $parentnodename, $hassiteconfig) {
            }
        };
        method_settings::add_pages($admin, [$this->method($method, 'first')]);
        $this->assertNull($admin->locate(method_settings::CATEGORY));
        $this->assertNull($admin->locate(method_settings::section('first')));
    }

    public function test_no_category_without_pages(): void {
        $admin = $this->admin_tree();
        method_settings::add_pages($admin, [$this->method(new gradingform(), 'other', [])]);
        $this->assertNull($admin->locate(method_settings::CATEGORY));
    }

    public function test_url(): void {
        $this->assertStringEndsWith(
            '/admin/settings.php?section=gradingformsettingfirst',
            method_settings::url('first')->out(false)
        );
    }
}
