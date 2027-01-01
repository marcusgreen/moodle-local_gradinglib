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
 * Tests for formatting remarks.
 *
 * @package    local_gradinglib
 * @category   test
 * @copyright  2026 Marcus Green
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
#[\PHPUnit\Framework\Attributes\CoversClass(text_formatter::class)]
final class text_formatter_test extends \advanced_testcase {
    /**
     * Returns the remark as HTML.
     *
     * @param string $remark
     * @return string
     */
    private function html(string $remark): string {
        return text_formatter::remark_html($remark, \context_system::instance());
    }

    public function test_markdown_is_formatted(): void {
        $html = $this->html("**Good** use of *evidence*.\n\n- one\n- two\n\n[Help](https://example.com/a_b_c)");
        $this->assertStringContainsString('<strong>Good</strong> use of <em>evidence</em>', $html);
        $this->assertMatchesRegularExpression('~<ul>\s*<li>one</li>\s*<li>two</li>\s*</ul>~', $html);
        $this->assertStringContainsString('href="https://example.com/a_b_c"', $html);
        $this->assertSame('', $this->html(" \n"));
    }

    public function test_line_breaks_are_kept(): void {
        $this->assertMatchesRegularExpression('~One<br\s*/?>\s*Two~', $this->html("One\r\nTwo"));
    }

    /**
     * Text that only looks like markup comes out as it was typed.
     *
     * @param string $remark
     */
    #[\PHPUnit\Framework\Attributes\DataProvider('literal_provider')]
    public function test_other_text_is_unchanged(string $remark): void {
        $this->assertSame($remark, text_formatter::remark_plain_text($remark, \context_system::instance()));
    }

    /**
     * Remarks without Markdown.
     *
     * @return array
     */
    public static function literal_provider(): array {
        return [
            'tags and entities' => ['Use a <section> tag: if a<b then stop &amp; "think"'],
            'script' => ['<script>alert(1)</script> is unsafe'],
            'underscores' => ['Call get_user_name here'],
            'times' => ['5 * 3 * 2 = 30'],
            'number sign' => ['#1 mistake: no source'],
            'two number signs' => ['##1 mistake: no source'],
            'multi-language span' => ['<span lang="en" class="multilang">Good</span>'],
        ];
    }

    public function test_html_is_never_run(): void {
        $html = $this->html("<script>alert(1)</script> <img src=x onerror=alert(1)>\n\n<div onclick=\"alert(1)\">x</div>");
        $this->assertDoesNotMatchRegularExpression('~<(script|img|div)~', $html);

        foreach (['[x](javascript:alert(1))', "[x][1]\n\n[1]: javascript:alert(1)", '<javascript:alert(1)>'] as $link) {
            $this->assertStringNotContainsString('href="javascript', $this->html($link));
        }
        $this->assertDoesNotMatchRegularExpression('~<[^>]*onclick~', $this->html('[x](https://example.com){onclick=alert(1)}'));
    }

    public function test_code_shows_tags(): void {
        $this->assertStringContainsString('<code>&lt;b&gt; &amp;amp;</code>', $this->html("Write \x60<b> &amp;\x60"));
    }

    public function test_headings_and_code_blocks(): void {
        $this->assertMatchesRegularExpression('~<h2[^>]*>Next time</h2>~', $this->html('## Next time'));
        $this->assertStringContainsString('#include &lt;a&gt;', $this->html("~~~\n#include <a>\n~~~"));
        $this->assertStringNotContainsString('\\', $this->html("~~~\n#include <a>\n~~~"));
    }

    public function test_plain_text(): void {
        $text = text_formatter::remark_plain_text("**Good**\nwork\n\n- one\n- two", \context_system::instance());
        $this->assertSame('Good, work, one, two', $text);
    }

    public function test_ai_message(): void {
        $html = fn(string $message): string => text_formatter::ai_message_html($message, \context_system::instance());
        $this->assertStringContainsString('<strong>Evidence</strong> to 40', $html('I raised **Evidence** to 40.'));
        $this->assertMatchesRegularExpression('~<li>one</li>~', $html("Changes:\n\n- one\n- two"));
        $this->assertStringContainsString('<p><strong>Changes</strong></p>', $html('## Changes'));
        $this->assertStringContainsString('&lt;script&gt;', $html('<script>alert(1)</script>'));
        $this->assertSame('', $html(''));

        // Nothing that loads or leads to another site.
        $message = $html('See ![x](https://example.com/?secret) and [this page](https://example.com/).');
        $this->assertStringContainsString('this page', $message);
        $this->assertDoesNotMatchRegularExpression('~<(img|a)\b~', $message);
    }

    public function test_filters_run(): void {
        global $CFG;
        require_once($CFG->libdir . '/filterlib.php');
        $this->resetAfterTest();
        filter_set_global_state('emoticon', TEXTFILTER_ON);
        set_config('formats', FORMAT_HTML, 'filter_emoticon');
        $this->assertStringContainsString('<img', $this->html('Well done :-)'));
    }
}
