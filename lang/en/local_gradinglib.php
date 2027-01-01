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

/**
 * Strings of the grading library.
 *
 * @package    local_gradinglib
 * @copyright  2026 Marcus Green
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['aiapply'] = 'Apply as draft';
$string['aiassistant'] = 'AI assistant';
$string['aiassistantname'] = 'Assistant';
$string['aiconversation'] = 'Conversation';
$string['aiconversationempty'] = 'Ask for a grading form, or for changes to the current one.';
$string['aidisabled'] = 'The AI assistant is turned off for this site.';
$string['aidisclaimer'] = 'The assistant reads the course material you select and sends it to the site\'s AI provider. AI can make mistakes: check the proposed form before you use it.';
$string['aierror'] = 'The AI request failed: {$a}';
$string['aierrorempty'] = 'The AI system returned an empty reply.';
$string['aiformused'] = 'This grading form has already been used for grading, so it can\'t be replaced.';
$string['aiinstruction'] = 'Instruction';
$string['aiinvalidrequest'] = 'The request to the AI assistant is not valid.';
$string['ainoreply'] = 'The assistant did not add a message.';
$string['aipolicynotaccepted'] = 'Accept the AI policy before using the AI assistant.';
$string['aipreview'] = 'Proposed grading form';
$string['aipreviewempty'] = 'The grading form the assistant proposes will appear here.';
$string['aiproposalinvalid'] = 'The assistant proposed a grading form that is not valid: {$a}';
$string['aisend'] = 'Send';
$string['aisize'] = 'Selected material: about {$a->used} of {$a->budget} characters.';
$string['aisizeover'] = 'Selected material: about {$a->used} characters. Only {$a->budget} are sent, so longer material is shortened.';
$string['aisourcelength'] = 'about {$a} characters';
$string['aisources'] = 'Course material to read';
$string['aisourcesnone'] = 'There is no course material the assistant can read.';
$string['aistartagain'] = 'Start again';
$string['aiunavailable'] = 'The AI assistant is not available. AI tools may be turned off for this course, or no AI provider is enabled for generating text.';
$string['aiworking'] = 'Waiting for the AI…';
$string['aiyou'] = 'You';
$string['insertcomment'] = 'Insert frequently used comment';
$string['invalidrequest'] = 'The request is not valid.';
$string['markdownhint'] = 'You can use Markdown, such as **bold**.';
$string['pluginname'] = 'Grading library';
$string['popoutmaximise'] = 'Maximise grading form';
$string['popoutresize'] = 'Resize grading form';
$string['popoutresizehelp'] = 'Use the arrow keys to change the size, with Shift for bigger steps. Home makes it as small as possible and End as large as possible.';
$string['popoutsize'] = 'Grading form {$a->width} by {$a->height} pixels';
$string['previewempty'] = 'There is no text to preview yet.';
$string['previewremark'] = 'Preview of the remark';
$string['privacy:metadata'] = 'The grading library doesn\'t store any personal data. Grading methods that use it store their own.';
