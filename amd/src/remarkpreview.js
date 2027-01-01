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
 * Shows a marker how a remark will look before it is saved.
 *
 * Each remark has a button rendered from local_gradinglib/remark_preview, which names the textarea to show. A grading
 * method calls {@see watch()} with its grading form.
 *
 * @module     local_gradinglib/remarkpreview
 * @copyright  2026 Marcus Green
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

import {getString} from 'core/str';
import {notifyFilterContentUpdated} from 'core_filters/events';
import Modal from 'core/modal';
import Notification from 'core/notification';
import Pending from 'core/pending';
import {renderRemark} from 'local_gradinglib/repository';

const BUTTON = '[data-action="local_gradinglib-previewremark"]';

/**
 * Shows the remark.
 *
 * @param {HTMLElement} button the button that was used
 */
const open = async(button) => {
    const pending = new Pending('local_gradinglib/remarkpreview:open');
    const remark = document.getElementById(button.dataset.target).value;
    try {
        const html = remark.trim() === ''
            ? await getString('previewempty', 'local_gradinglib')
            : await renderRemark(Number(button.dataset.contextid), remark);
        const modal = await Modal.create({
            title: getString('previewremark', 'local_gradinglib'),
            body: html,
            removeOnClose: true,
            returnElement: button,
            show: true,
        });
        // For filters that work in the browser, such as the one for mathematics.
        notifyFilterContentUpdated(modal.getBody()[0].children);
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
    root.addEventListener('click', (event) => {
        const button = event.target.closest(BUTTON);
        if (button) {
            event.preventDefault();
            open(button);
        }
    });
};
