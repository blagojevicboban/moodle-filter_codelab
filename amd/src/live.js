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
 * Follow the teacher: a teacher broadcasts an example live (the code and the line of the debugger, at most once a
 * second while it changes, at once at each step), and the students of the page are offered to follow it. Following is
 * never automatic: the editor then shows the teacher's code read-only, Take a copy keeps it as the student's own code,
 * and Stop following brings back the student's code. Short web service calls and polling, so it works on every host.
 *
 * @module     filter_codelab/live
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

import Ajax from 'core/ajax';
import {getStrings} from 'core/str';

/** Milliseconds between the polls of a student: looking for a broadcast, following one; and after failures. */
export const POLL = 5000;
export const FOLLOW_POLL = 1500;
export const BACKOFF = [5000, 10000, 30000];

/** Milliseconds between the sends of the teacher while the code changes. */
export const SEND = 1000;

const KEYS = ['livebroadcast', 'livebroadcaststop', 'livebadge', 'livefollowers', 'liveoffer', 'livefollow',
    'livefollowing', 'livetakecopy', 'livestop', 'livereconnecting', 'liveended'];
let strings = null;

/**
 * The strings of follow the teacher.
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
 * Call a web service of the filter.
 *
 * @param {string} name without the prefix filter_codelab_live_
 * @param {Object} args
 * @returns {Promise<Object>}
 */
const call = (name, args) => Ajax.call([{methodname: `filter_codelab_live_${name}`, args}])[0];

/**
 * The delay of the next poll of a student after failures in a row.
 *
 * @param {number} failures
 * @param {boolean} following
 * @returns {number} milliseconds
 */
export const nextDelay = (failures, following) => {
    if (failures > 0) {
        return BACKOFF[Math.min(failures, BACKOFF.length) - 1];
    }
    return following ? FOLLOW_POLL : POLL;
};

/**
 * Remember the line the debugger marks (sessions call editor.highlightLine), and tell when it changes.
 *
 * @param {Object} editor of tiny_codelab/monaco
 * @param {function(): void} changed
 * @returns {function(): number} the marked line, 0 for none
 */
const watchLine = (editor, changed) => {
    let line = 0;
    const original = editor.highlightLine;
    editor.highlightLine = (value, ...rest) => {
        const next = Number(value) || 0;
        original(value, ...rest);
        if (next !== line) {
            line = next;
            changed();
        }
    };
    return () => line;
};

/**
 * The teacher's button Broadcast live and the badge with the followers.
 *
 * @param {Object} args
 * @param {HTMLElement} args.toolbar
 * @param {HTMLElement} args.before the toolbar element the button goes before
 * @param {Object} args.editor
 * @param {function(): string} args.getMain the code of the example
 * @param {number} args.contextid
 * @param {string} args.workkey
 */
export const broadcaster = async({toolbar, before, editor, getMain, contextid, workkey}) => {
    const s = await loadStrings();
    const toggle = document.createElement('button');
    toggle.type = 'button';
    toggle.className = 'btn btn-secondary btn-sm filter_codelab-live-toggle';
    toggle.textContent = s.livebroadcast;
    toggle.setAttribute('aria-pressed', 'false');
    const badge = document.createElement('span');
    badge.className = 'filter_codelab-live-badge';
    badge.hidden = true;
    badge.setAttribute('role', 'status');
    toolbar.insertBefore(toggle, before);
    toolbar.insertBefore(badge, before);
    let on = false;
    let sent = '';
    let timer = null;
    const send = async(force = false) => {
        const state = {code: getMain(), line: line()};
        const key = JSON.stringify(state);
        if (!on || (!force && key === sent)) {
            return;
        }
        sent = key;
        try {
            const result = await call('publish', {contextid, workkey, ...state, file: '', ended: false});
            badge.textContent = `${s.livebadge} · ${s.livefollowers.replace('{$a}', String(result.followers))}`;
        } catch (e) {
            sent = '';
        }
    };
    // A step is sent at once.
    const line = watchLine(editor, () => send());
    const end = () => {
        const args = {contextid, workkey, code: '', line: 0, file: '', ended: true};
        // Leaving the page: the end is sent with the page going away (sendBeacon), so followers stop at once.
        const url = `${M.cfg.wwwroot}/lib/ajax/service.php?sesskey=${M.cfg.sesskey}&info=filter_codelab_live_publish`;
        const body = JSON.stringify([{index: 0, methodname: 'filter_codelab_live_publish', args}]);
        if (!navigator.sendBeacon?.(url, new Blob([body], {type: 'application/json'}))) {
            call('publish', args).catch(() => null);
        }
    };
    toggle.addEventListener('click', () => {
        on = !on;
        toggle.setAttribute('aria-pressed', String(on));
        toggle.textContent = on ? s.livebroadcaststop : s.livebroadcast;
        toggle.classList.toggle('btn-danger', on);
        badge.hidden = !on;
        if (on) {
            badge.textContent = s.livebadge;
            sent = '';
            send(true);
            timer = setInterval(() => send(), SEND);
        } else {
            clearInterval(timer);
            end();
        }
    });
    window.addEventListener('pagehide', () => {
        if (on) {
            end();
        }
    });
};

/**
 * The students' side: polling for a broadcast of the example, the offer to follow it, and following.
 *
 * @param {Object} args
 * @param {HTMLElement} args.viewer the example (the bar goes above its editor)
 * @param {HTMLElement} args.before the element the bar goes before
 * @param {Object} args.editor
 * @param {function(): string} args.getMain
 * @param {function(): void} args.showMain show the tab of the main file
 * @param {boolean} args.editable whether the reader may edit the example
 * @param {number} args.contextid
 * @param {string} args.workkey
 */
export const follower = async({viewer, before, editor, getMain, showMain, editable, contextid, workkey}) => {
    const s = await loadStrings();
    const bar = document.createElement('div');
    bar.className = 'filter_codelab-live-bar alert alert-info py-1 px-2 mb-1 d-flex flex-wrap align-items-center gap-2';
    bar.setAttribute('role', 'status');
    bar.hidden = true;
    const text = document.createElement('span');
    const button = (label, action) => {
        const b = document.createElement('button');
        b.type = 'button';
        b.className = 'btn btn-sm btn-primary';
        b.textContent = label;
        b.addEventListener('click', action);
        return b;
    };
    const state = {seq: 0, following: false, own: '', failures: 0, teacher: '', timer: null};
    const followButton = button(s.livefollow, () => follow());
    const copyButton = button(s.livetakecopy, () => stop(true));
    const stopButton = button(s.livestop, () => stop(false));
    bar.append(text, followButton, copyButton, stopButton);
    viewer.insertBefore(bar, before);
    const show = (live) => {
        bar.hidden = !live && !state.following;
        followButton.hidden = state.following;
        copyButton.hidden = stopButton.hidden = !state.following || !editable;
        stopButton.hidden = !state.following;
        text.textContent = state.following ? s.livefollowing.replace('{$a}', state.teacher)
            : s.liveoffer.replace('{$a}', state.teacher);
    };
    const apply = (result) => {
        showMain();
        editor.following = true;
        editor.setValue(result.code);
        editor.highlightLine(result.line || null);
    };
    const follow = async() => {
        state.own = getMain();
        state.following = true;
        editor.following = true;
        editor.setReadOnly(true);
        state.seq = 0;
        show(true);
        schedule(0);
    };
    const stop = (keep) => {
        state.following = false;
        editor.highlightLine(null);
        if (!keep) {
            editor.setValue(state.own);
        }
        editor.following = false;
        editor.setReadOnly(!editable);
        state.seq = 0;
        show(false);
        schedule(nextDelay(0, false));
    };
    const poll = async() => {
        if (document.hidden) {
            schedule(POLL);
            return;
        }
        try {
            const result = await call('get', {contextid, workkey, since: state.following ? state.seq : 0,
                following: state.following});
            state.failures = 0;
            if (!result.live) {
                if (state.following) {
                    text.textContent = s.liveended;
                    stop(false);
                }
                bar.hidden = true;
            } else {
                if (!result.unchanged) {
                    state.teacher = result.teacher;
                    if (state.following) {
                        state.seq = result.seq;
                        apply(result);
                    }
                }
                show(true);
            }
        } catch (e) {
            state.failures++;
            if (!bar.hidden) {
                text.textContent = s.livereconnecting;
            }
        }
        schedule(nextDelay(state.failures, state.following));
    };
    const schedule = (delay) => {
        clearTimeout(state.timer);
        state.timer = setTimeout(poll, delay);
    };
    document.addEventListener('visibilitychange', () => {
        if (!document.hidden) {
            schedule(0);
        }
    });
    schedule(POLL);
};
