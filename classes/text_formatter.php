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

use context;
use Michelf\MarkdownExtra;

/**
 * Formats the texts of grading forms.
 *
 * @package    local_gradinglib
 * @copyright  2026 Marcus Green
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class text_formatter {
    /**
     * Formats a remark, which a marker wrote as Markdown in a plain textarea.
     *
     * Unlike Moodle's own Markdown format, this shows HTML as it was typed, so that a remark can mention a <section>
     * tag or a<b, and keeps single line breaks, as in any textarea. Text filters run, so {mlang} works.
     *
     * @param string $remark
     * @param context $context where the remark is shown
     * @return string HTML that is safe to show
     */
    public static function remark_html(string $remark, context $context): string {
        if (trim($remark) === '') {
            return '';
        }
        // The name of the overridden method is not ours to choose.
        // phpcs:disable moodle.NamingConventions.ValidFunctionName.LowercaseMethod
        $parser = new class extends MarkdownExtra {
            /**
             * Turns lines into headings, but only with a space after the number sign, so that "#1 mistake" stays as it is.
             *
             * @param string $text
             * @return string
             */
            protected function doHeaders($text): string {
                return parent::doHeaders(preg_replace('/^#+(?=[^#\s])/m', '\\\\$0', $text));
            }
        };
        // phpcs:enable
        $parser->no_markup = true;
        $parser->no_entities = true;
        $parser->hard_wrap = true;
        // Still cleaned by format_text(), which removes unsafe links.
        return format_text($parser->transform($remark), FORMAT_HTML, ['context' => $context]);
    }

    /**
     * Formats a message from an AI, with text formatting, lists and code only.
     *
     * Links and images are left out, as an image could send data to another site as soon as it is shown.
     *
     * @param string $message Markdown
     * @param context $context where the message is shown
     * @return string HTML that is safe to show
     */
    public static function ai_message_html(string $message, context $context): string {
        $html = self::remark_html($message, $context);
        $html = preg_replace(['~<h[1-6][^>]*>~i', '~</h[1-6]>~i'], ['<p><strong>', '</strong></p>'], $html);
        return strip_tags($html, ['p', 'br', 'strong', 'em', 'ul', 'ol', 'li', 'code', 'pre', 'blockquote']);
    }

    /**
     * Converts a remark to plain text on one line, without the Markdown, for a download or an accessible name.
     *
     * @param string $remark
     * @param context $context
     * @return string not escaped
     */
    public static function remark_plain_text(string $remark, context $context): string {
        return self::html_to_plain(self::remark_html($remark, $context));
    }

    /**
     * Converts formatted HTML to plain text on one line. Blocks and lines are joined with commas.
     *
     * @param string $html
     * @return string not escaped
     */
    public static function html_to_plain(string $html): string {
        $html = preg_replace('~</(p|li|h[1-6]|div|tr|td|th)>|<br\s*/?>~i', "\n", $html);
        $text = html_entity_decode(strip_tags($html), ENT_QUOTES | ENT_HTML5, 'UTF-8');
        $lines = array_map(fn($line) => trim(preg_replace('/\s+/u', ' ', $line)), explode("\n", $text));
        return implode(', ', array_filter($lines, fn($line) => $line !== ''));
    }
}
