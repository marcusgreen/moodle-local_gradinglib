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
 * Inserts a frequently used comment into a remark.
 *
 * A grading method puts the comments on its grading form as a JSON list of texts, in the attribute
 * data-local_gradinglib-comments, and calls {@see watch()} with the form. Each remark has a button rendered from
 * local_gradinglib/comment_button, which names the textarea that the comment goes into.
 *
 * Comments are plain text and are inserted exactly as they were written.
 *
 * @module     local_gradinglib/commentchooser
 * @copyright  2026 Marcus Green
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

import {getString} from 'core/str';
import Modal from 'core/modal';
import Notification from 'core/notification';
import Pending from 'core/pending';
import Templates from 'core/templates';

const ATTRIBUTE = 'data-local_gradinglib-comments';

const SELECTORS = {
    OPEN: '[data-action="local_gradinglib-opencomments"]',
    INSERT: '[data-action="local_gradinglib-insertcomment"]',
};

/**
 * Adds a comment to a textarea, on a new line if there is text already.
 *
 * @param {HTMLTextAreaElement} textarea
 * @param {String} comment
 */
const insert = (textarea, comment) => {
    const before = textarea.value.trim() === '' ? '' : textarea.value.replace(/\n$/, '') + '\n';
    textarea.value = before + comment;
    // Setting the value tells nobody, and the page has to know that there is something to save.
    textarea.dispatchEvent(new Event('input', {bubbles: true}));
    textarea.dispatchEvent(new Event('change', {bubbles: true}));
};

/**
 * Shows the comments, and inserts the one that is chosen.
 *
 * @param {String[]} comments
 * @param {HTMLElement} button the button that was used
 */
const open = async(comments, button) => {
    const textarea = document.getElementById(button.dataset.target);
    const pending = new Pending('local_gradinglib/commentchooser:open');
    try {
        const modal = await Modal.create({
            title: getString('insertcomment', 'local_gradinglib'),
            body: Templates.render('local_gradinglib/comment_chooser', {
                comments: comments.map((text, index) => ({index, text})),
            }),
            removeOnClose: true,
            returnElement: button,
            show: true,
        });
        modal.getRoot()[0].addEventListener('click', (event) => {
            const choice = event.target.closest(SELECTORS.INSERT);
            if (!choice) {
                return;
            }
            insert(textarea, comments[choice.dataset.index]);
            // Carry on typing after the comment.
            modal.setReturnElement(textarea);
            modal.destroy();
        });
    } catch (error) {
        Notification.exception(error);
    } finally {
        pending.resolve();
    }
};

/**
 * Makes the buttons of a grading form work.
 *
 * @param {HTMLElement} root the grading form
 */
export const watch = (root) => {
    const comments = JSON.parse(root.getAttribute(ATTRIBUTE) || '[]');
    if (!comments.length) {
        return;
    }
    root.addEventListener('click', (event) => {
        const button = event.target.closest(SELECTORS.OPEN);
        if (button) {
            event.preventDefault();
            open(comments, button);
        }
    });
};
