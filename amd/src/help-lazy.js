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
 * Ask for help: the student's button on an example, the wait for the teacher and the answer above the editor; and the
 * number of raised hands on the Class buttons of a teacher, also while the panels are closed. Short web service calls
 * and polling: a student polls only while waiting, a teacher once for the whole page.
 *
 * @module     filter_codelab/help-lazy
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

import Ajax from 'core/ajax';
import {getStrings} from 'core/str';

/** Milliseconds between the polls of a waiting student and of a teacher, and after failures in a row. */
export const WAIT_POLL = 6000;
export const HANDS_POLL = 15000;
export const BACKOFF = [15000, 30000, 60000];

const KEYS = ['helpanswer', 'helpask', 'helpdismiss', 'helpdone', 'helplower', 'helpwaiting', 'classworkhands'];
let strings = null;

/**
 * The strings of the requests for help.
 *
 * @returns {Promise<Object<string, string>>}
 */
const loadStrings = async() => {
    if (!strings) {
        const values = await getStrings(KEYS.map((key) => ({key, component: 'filter_codelab'})));
        strings = Object.fromEntries(KEYS.map((key, i) => [key, values[i]]));
    }
    return strings;
};

/**
 * Call a web service of the requests for help.
 *
 * @param {string} name without the prefix filter_codelab_help_
 * @param {Object} args
 * @returns {Promise<Object>}
 */
const call = (name, args) => Ajax.call([{methodname: `filter_codelab_help_${name}`, args}])[0];

/**
 * The delay of the next poll.
 *
 * @param {number} normal milliseconds without failures
 * @param {number} failures failures in a row
 * @returns {number} milliseconds
 */
export const nextDelay = (normal, failures) =>
    (failures > 0 ? BACKOFF[Math.min(failures, BACKOFF.length) - 1] : normal);

/**
 * What the student sees: the view of a request.
 *
 * @param {{raised: boolean, answered: boolean, hint: string}} request
 * @returns {string} none, waiting, hint (an answer with text) or done (the teacher only lowered the hand)
 */
export const viewOf = (request) => {
    if (request.raised) {
        return 'waiting';
    }
    if (!request.answered) {
        return 'none';
    }
    return request.hint ? 'hint' : 'done';
};

/**
 * Call a function again and again, not while the page is hidden; a page shown again is asked at once.
 *
 * @param {function(): Promise<void>} ask rejects on a failure
 * @param {number} normal milliseconds between two calls
 * @returns {{start: function(number=): void, stop: function(): void}}
 */
const poller = (ask, normal) => {
    let timer = null;
    let on = false;
    let failures = 0;
    const plan = (delay) => {
        clearTimeout(timer);
        timer = setTimeout(tick, delay);
    };
    const tick = async() => {
        if (document.hidden) {
            return;
        }
        try {
            await ask();
            failures = 0;
        } catch (e) {
            failures++;
        }
        if (on) {
            plan(nextDelay(normal, failures));
        }
    };
    document.addEventListener('visibilitychange', () => {
        if (on && !document.hidden) {
            plan(0);
        }
    });
    return {
        start: (delay = normal) => {
            on = true;
            plan(delay);
        },
        stop: () => {
            on = false;
            clearTimeout(timer);
        },
    };
};

/**
 * The student's side: the button Ask for help and the bar with the state of the request or the answer.
 *
 * @param {Object} args
 * @param {HTMLElement} args.toolbar
 * @param {HTMLElement} args.before the toolbar element the button goes before
 * @param {HTMLElement} args.host the element the bar goes before
 * @param {number} args.contextid
 * @param {string} args.workkey
 * @param {?Object} args.request the request at the start of the page (filter_codelab_get_my_work)
 * @param {function(): Promise<void>} args.flush sends the student's last changes, so the teacher sees them
 */
export const helpButton = async({toolbar, before, host, contextid, workkey, request, flush}) => {
    const s = await loadStrings();
    const toggle = document.createElement('button');
    toggle.type = 'button';
    toggle.className = 'btn btn-secondary btn-sm';
    toggle.dataset.action = 'help';
    toolbar.insertBefore(toggle, before);
    const bar = document.createElement('div');
    bar.className = 'filter_codelab-help-bar alert py-1 px-2 mb-1';
    // The live region stays in the page (empty), so that screen readers read a text put into it.
    bar.setAttribute('role', 'status');
    const text = document.createElement('div');
    text.className = 'filter_codelab-help-text';
    const dismiss = document.createElement('button');
    dismiss.type = 'button';
    dismiss.className = 'btn btn-sm btn-primary';
    dismiss.dataset.action = 'helpdismiss';
    dismiss.textContent = s.helpdismiss;
    bar.append(text, dismiss);
    host.before(bar);
    let raised = false;

    const show = (state) => {
        const view = viewOf(state);
        raised = state.raised;
        toggle.textContent = raised ? s.helplower : s.helpask;
        toggle.classList.toggle('active', raised);
        bar.classList.toggle('filter_codelab-help-empty', view === 'none');
        bar.classList.toggle('alert-info', view === 'waiting' || view === 'done');
        bar.classList.toggle('alert-success', view === 'hint');
        dismiss.hidden = view !== 'hint' && view !== 'done';
        const parts = [];
        if (view === 'waiting') {
            parts.push(s.helpwaiting);
        } else if (view === 'done') {
            parts.push(s.helpdone);
        } else if (view === 'hint') {
            const from = document.createElement('strong');
            from.textContent = s.helpanswer.replace('{$a}', state.teacher);
            const hint = document.createElement('div');
            hint.className = 'filter_codelab-help-hint';
            hint.textContent = state.hint;
            parts.push(from, hint);
        }
        text.replaceChildren(...parts);
    };
    // Changed by every click, so the answer to an older poll cannot undo the click.
    let clicks = 0;
    const wait = poller(async() => {
        const now = clicks;
        const state = await call('state', {contextid, workkey});
        if (now !== clicks) {
            return;
        }
        if (!state.raised) {
            wait.stop();
        }
        if (state.raised !== raised) {
            show(state);
        }
    }, WAIT_POLL);
    const ask = async(up) => {
        clicks++;
        toggle.disabled = dismiss.disabled = true;
        try {
            if (up) {
                await flush();
            }
            const state = await call('ask', {contextid, workkey, raised: up});
            show(state);
            if (state.raised) {
                wait.start();
            } else {
                wait.stop();
            }
        } catch (e) {
            text.textContent = e?.message || String(e);
            bar.classList.remove('filter_codelab-help-empty');
        } finally {
            toggle.disabled = dismiss.disabled = false;
        }
    };
    toggle.addEventListener('click', async() => {
        await ask(!raised);
        toggle.focus();
    });
    dismiss.addEventListener('click', async() => {
        await ask(false);
        toggle.focus();
    });
    const first = request || {raised: false, answered: false, hint: '', teacher: ''};
    show(first);
    if (first.raised) {
        wait.start();
    }
};

/** The Class buttons of the page that show their raised hands, by work key. */
const listeners = new Map();
let watching = null;

/**
 * The teacher's side: show on a Class button how many students ask for help on its example.
 *
 * @param {HTMLButtonElement} toggle the Class button
 * @param {number} contextid
 * @param {string} workkey
 * @param {function(): void} changed the number changed (an open panel then refreshes)
 * @returns {Promise<function(number): void>} sets the number (after the panel loaded the class)
 */
export const handsBadge = async(toggle, contextid, workkey, changed) => {
    const s = await loadStrings();
    const badge = document.createElement('span');
    badge.className = 'badge filter_codelab-class-hand filter_codelab-class-hands';
    badge.hidden = true;
    toggle.append(' ', badge);
    let count = 0;
    const set = (value) => {
        count = value;
        badge.hidden = value === 0;
        // The number for the eye, the whole sentence for screen readers and as a tooltip.
        const label = document.createElement('span');
        label.className = 'visually-hidden sr-only';
        label.textContent = s.classworkhands.replace('{$a}', String(value));
        const number = document.createElement('span');
        number.setAttribute('aria-hidden', 'true');
        number.textContent = String(value);
        badge.replaceChildren(number, label);
        badge.title = label.textContent;
    };
    listeners.set(workkey, (value) => {
        if (value !== count) {
            set(value);
            changed();
        }
    });
    if (!watching) {
        watching = poller(async() => {
            const {hands} = await call('hands', {contextid});
            const counts = new Map(hands.map((hand) => [hand.workkey, hand.count]));
            listeners.forEach((listener, key) => listener(counts.get(key) || 0));
        }, HANDS_POLL);
        watching.start(1000);
    }
    return set;
};

/**
 * Answer a student.
 *
 * @param {number} contextid
 * @param {string} workkey
 * @param {number} userid
 * @param {string} hint empty to only lower the hand
 * @returns {Promise<{answered: boolean}>}
 */
export const answer = (contextid, workkey, userid, hint) => call('reply', {contextid, workkey, userid, hint});
