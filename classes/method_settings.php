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

use core\plugininfo\base;

/**
 * Adds the settings pages of grading methods to Site administration.
 *
 * Core doesn't load settings.php for grading methods (MDL-65955), so this does it for the methods that depend on this
 * library. They write an ordinary settings.php, and Moodle saves the values under the method's own name. Once core loads
 * the settings itself, this adds nothing.
 *
 * @package    local_gradinglib
 * @copyright  2026 Marcus Green
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class method_settings {
    /** @var string name of the category in the admin tree that the pages are in */
    public const CATEGORY = 'local_gradinglib_methods';

    /**
     * Adds a page for each grading method that depends on this library and has a settings.php.
     *
     * @param \admin_root $admin the admin tree
     * @param base[]|null $methods the grading methods to look at, or null for all that are installed
     */
    public static function add_pages(\admin_root $admin, ?array $methods = null): void {
        $methods ??= \core_plugin_manager::instance()->get_plugins_of_type('gradingform');
        $methods = array_filter($methods, [self::class, 'needs_page']);
        if (!$methods) {
            return;
        }
        \core_collator::asort_objects_by_property($methods, 'displayname');
        $admin->add('grades', new \admin_category(self::CATEGORY, new \lang_string('gradingmethods', 'grading')));
        foreach ($methods as $method) {
            self::add_page($admin, $method);
        }
    }

    /**
     * The name of a method's settings page, which is the section in the address of the page.
     *
     * It follows the names that core gives to the settings pages of other types of plugin.
     *
     * @param string $method name of the method, without gradingform_
     * @return string
     */
    public static function section(string $method): string {
        return 'gradingformsetting' . $method;
    }

    /**
     * The address of a method's settings page.
     *
     * @param string $method name of the method, without gradingform_
     * @return \moodle_url
     */
    public static function url(string $method): \moodle_url {
        return new \moodle_url('/admin/settings.php', ['section' => self::section($method)]);
    }

    /**
     * Whether this library has to add the settings page of a method.
     *
     * @param base $method
     * @return bool
     */
    protected static function needs_page(base $method): bool {
        return !self::core_loads_settings($method)
            && $method->is_installed_and_upgraded()
            && array_key_exists('local_gradinglib', $method->get_other_required_plugins())
            && file_exists($method->full_path('settings.php'));
    }

    /**
     * Whether core loads the settings of grading methods itself.
     *
     * The base class has a load_settings() that does nothing, so look for one that replaces it.
     *
     * @param base $method
     * @return bool
     */
    protected static function core_loads_settings(base $method): bool {
        return (new \ReflectionMethod($method, 'load_settings'))->getDeclaringClass()->getName() !== base::class;
    }

    /**
     * Adds the page of one method.
     *
     * @param \admin_root $admin the admin tree
     * @param base $method
     */
    protected static function add_page(\admin_root $admin, base $method): void {
        global $CFG, $USER, $DB, $OUTPUT, $PAGE; // In case settings.php refers to them.

        // The names that settings.php of other types of plugin can use.
        $ADMIN = $admin;
        $plugininfo = $method;
        $hassiteconfig = true;
        $settings = new \admin_settingpage(self::section($method->name), $method->displayname, 'moodle/site:config');
        include($method->full_path('settings.php')); // This may set $settings to null.
        if ($settings) {
            $ADMIN->add(self::CATEGORY, $settings);
        }
    }
}
