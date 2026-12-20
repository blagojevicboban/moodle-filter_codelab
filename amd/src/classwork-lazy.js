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
 * The class view of an example: a student's changed copy and the result of its last run are sent to the server
 * (filter_codelab_save_work); the teacher opens the Class panel and sees the copies of the students as cards (name,
 * runs or error, the code), refreshed while it is open, shows one large on the projector or opens it in their own
 * editor to run it. As the class view of the algorithm plugins.
 *
 * A bar of the class sums up the statuses (runs, error, not run, not started) and filters the cards with one click; with
 * the names hidden (projector mode) the students are Student 1, Student 2... in the same order all through the session.
 *
 * @module     filter_codelab/classwork-lazy
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
import Ajax from 'core/ajax';
import {getStrings} from 'core/str';

/** Seconds between two refreshes of an open Class panel. */
const REFRESH_SECONDS = 20;

/** Lines of the code shown on a card. */
const CARD_LINES = 12;

const KEYS = ['classwork', 'classworkall', 'classworkanon', 'classworkclose', 'classworkcount', 'classworkdiff',
    'classworkempty', 'classworkerror', 'classworkfilter', 'classworkfull', 'classworknone', 'classworknotrun',
    'classworknotstarted', 'classworkok', 'classworkrefresh', 'classworkstudent', 'classworkuse'];

/**
 * The filters of the Class panel, in the order of their buttons: all copies, one status ('' is not run), or the
 * students without a copy (notstarted).
 */
export const FILTERS = ['all', 'ok', 'error', '', 'notstarted'];

/** The statuses of the bar of the class, in its order. */
export const BAR = ['ok', 'error', '', 'notstarted'];

/** Where the projector mode (names hidden) is kept for the next pages. */
const ANON_KEY = 'filter_codelab_classanon';

/**
 * The status of a copy as the filters know it: ok, error, or '' (not run, also for an unknown status).
 *
 * @param {{status: string}} copy
 * @returns {string}
 */
const statusKey = (copy) => (copy.status === 'ok' || copy.status === 'error' ? copy.status : '');

/**
 * How many copies (or students) each filter shows.
 *
 * @param {Array<{status: string}>} copies
 * @param {Array<Object>} [notstarted] the students without a copy
 * @returns {Object<string, number>} all, ok, error, '' (not run) and notstarted
 */
export const countByStatus = (copies, notstarted = []) => {
    const counts = {all: copies.length, ok: 0, error: 0, '': 0, notstarted: notstarted.length};
    copies.forEach((copy) => {
        counts[statusKey(copy)]++;
    });
    return counts;
};

/**
 * The copies a filter shows, in their order.
 *
 * @param {Array<{status: string}>} copies
 * @param {string} filter one of FILTERS
 * @returns {Array<{status: string}>}
 */
export const filterCopies = (copies, filter) =>
    (filter === 'all' ? copies : copies.filter((copy) => statusKey(copy) === filter));

/**
 * The names of the projector mode: each student gets a number the first time they are seen (the students of one load
 * in the order of their id), so a student keeps their number while the page is open.
 *
 * @returns {function(Array<{userid: number}>): void} numbers the students not numbered yet; its .number(userid) gives
 *     the number of a student
 */
export const anonymizer = () => {
    const numbers = new Map();
    const add = (users) => {
        users.map((u) => Number(u.userid)).filter((id) => !numbers.has(id)).sort((a, b) => a - b)
            .forEach((id) => numbers.set(id, numbers.size + 1));
    };
    add.number = (userid) => numbers.get(Number(userid)) || 0;
    return add;
};

/**
 * The parts of the bar of the class: each status with its count and its share of the students, in percent.
 *
 * @param {Object<string, number>} counts of countByStatus
 * @returns {Array<{key: string, count: number, percent: number}>} only the statuses with students
 */
export const barParts = (counts) => {
    const total = BAR.reduce((sum, key) => sum + counts[key], 0);
    return BAR.filter((key) => counts[key] > 0)
        .map((key) => ({key, count: counts[key], percent: Math.round(counts[key] * 1000 / total) / 10}));
};

/**
 * Whether the names were hidden on the last page (localStorage may be unavailable: then they are shown).
 *
 * @returns {boolean}
 */
const anonStored = () => {
    try {
        return window.localStorage.getItem(ANON_KEY) === '1';
    } catch (e) {
        return false;
    }
};

/**
 * Keep the projector mode for the next pages.
 *
 * @param {boolean} on
 */
const storeAnon = (on) => {
    try {
        window.localStorage.setItem(ANON_KEY, on ? '1' : '0');
    } catch (e) {
        // Private mode: only this page.
    }
};

let strings = null;

/**
 * Strings, loaded once.
 *
 * @returns {Promise<Object<string, string>>}
 */
export const loadClassStrings = async() => {
    if (!strings) {
        const values = await getStrings(KEYS.map((key) => ({key, component: 'filter_codelab'})));
        strings = Object.fromEntries(KEYS.map((key, i) => [key, values[i]]));
    }
    return strings;
};

/**
 * The result of the last run, read from the status line of a console: ok, error, or '' while it runs or never ran.
 *
 * @param {?HTMLElement} panel
 * @returns {string}
 */
export const statusOf = (panel) => {
    const status = panel?.querySelector('.tiny_codelab-console-status');
    if (!status || /status-running/.test(status.className)) {
        return '';
    }
    return /status-ok/.test(status.className) ? 'ok' : 'error';
};

/**
 * What a student sends: the copy after a change (with no result yet) and after each run (with its result); the
 * original code removes the copy. Sends are spaced a little, so typing does not send every key.
 *
 * @param {{contextid: number}} work
 * @param {string} workkey which example of the page
 * @param {string} original the code of the example
 * @returns {function(string, string=): void} send(code, status)
 */
export const sharer = (work, workkey, original) => {
    let timer = null;
    let last = null;
    return (code, status = '') => {
        clearTimeout(timer);
        timer = setTimeout(() => {
            const text = code === original ? '' : code;
            const key = `${status}\n${text}`;
            if (key === last) {
                return;
            }
            last = key;
            Ajax.call([{methodname: 'filter_codelab_save_work',
                args: {contextid: work.contextid, workkey, code: text, status}}])[0].catch(() => {
                last = null;
            });
        }, status ? 200 : 2500);
    };
};

/**
 * An element with a class and optional text.
 *
 * @param {string} tag
 * @param {string} className
 * @param {string} [text]
 * @returns {HTMLElement}
 */
const el = (tag, className, text) => {
    const e = document.createElement(tag);
    e.className = className;
    if (text !== undefined) {
        e.textContent = text;
    }
    return e;
};

/**
 * A small button.
 *
 * @param {string} text
 * @param {string} action
 * @returns {HTMLButtonElement}
 */
const button = (text, action) => {
    const b = el('button', 'btn btn-outline-secondary btn-sm', text);
    b.type = 'button';
    b.dataset.action = action;
    return b;
};

/**
 * Compute a simple line-by-line LCS diff between the starter code and a student's copy.
 *
 * @param {string} original
 * @param {string} modified
 * @returns {Array<{type: string, text: string}>}
 */
export const diffLines = (original, modified) => {
    const a = String(original || '').split('\n');
    const b = String(modified || '').split('\n');
    const m = a.length;
    const n = b.length;
    const dp = Array.from({length: m + 1}, () => new Uint16Array(n + 1));
    for (let i = m - 1; i >= 0; i--) {
        for (let j = n - 1; j >= 0; j--) {
            dp[i][j] = a[i] === b[j] ? dp[i + 1][j + 1] + 1 : Math.max(dp[i + 1][j], dp[i][j + 1]);
        }
    }
    const out = [];
    let i = 0;
    let j = 0;
    while (i < m && j < n) {
        if (a[i] === b[j]) {
            out.push({type: 'same', text: a[i++]});
            j++;
        } else if (dp[i + 1][j] >= dp[i][j + 1]) {
            out.push({type: 'del', text: a[i++]});
        } else {
            out.push({type: 'add', text: b[j++]});
        }
    }
    while (i < m) {
        out.push({type: 'del', text: a[i++]});
    }
    while (j < n) {
        out.push({type: 'add', text: b[j++]});
    }
    return out;
};

/**
 * Render either plain code or highlighted diff lines into a <pre> element.
 *
 * @param {string} className
 * @param {string} code
 * @param {string} original
 * @param {boolean} showDiff
 * @param {number} maxLines 0 for unlimited
 * @returns {HTMLElement}
 */
const renderCodePre = (className, code, original, showDiff, maxLines = 0) => {
    const pre = el('pre', className);
    if (!showDiff) {
        const lines = code.split('\n');
        pre.textContent = maxLines && lines.length > maxLines
            ? `${lines.slice(0, maxLines).join('\n')}\n\u2026` : code;
        return pre;
    }
    const items = diffLines(original, code);
    const keep = items.filter((item, idx) => item.type !== 'same' ||
        (idx > 0 && items[idx - 1].type !== 'same') ||
        (idx + 1 < items.length && items[idx + 1].type !== 'same'));
    const shown = maxLines ? keep.slice(0, maxLines) : keep;
    const prefixes = {add: '+ ', del: '- ', same: '  '};
    shown.forEach((item) => {
        const prefix = prefixes[item.type] || '  ';
        const line = el('span', `filter_codelab-diff-${item.type}`, `${prefix}${item.text}\n`);
        pre.append(line);
    });
    if (maxLines && keep.length > maxLines) {
        pre.append(el('span', 'filter_codelab-diff-same', '\u2026'));
    }
    return pre;
};

/**
 * One copy shown large over the page (for the projector); Escape or Close ends it.
 *
 * @param {Object} copy
 * @param {Object<string, string>} s strings
 * @param {HTMLElement} back the element that gets the focus again
 * @param {string} original
 * @param {boolean} showDiff
 * @param {string} name the name shown (Student N in the projector mode)
 */
const showLarge = (copy, s, back, original, showDiff, name) => {
    const overlay = el('div', 'filter_codelab-class-full');
    overlay.setAttribute('role', 'dialog');
    overlay.setAttribute('aria-modal', 'true');
    overlay.setAttribute('aria-label', name);
    const head = el('div', 'filter_codelab-class-fullhead');
    const close = button(s.classworkclose, 'classfullclose');
    head.append(el('strong', '', name), close);
    const pre = renderCodePre('filter_codelab-class-fullcode', copy.code, original, showDiff, 0);
    overlay.append(head, pre);
    document.body.append(overlay);
    const end = () => {
        overlay.remove();
        document.removeEventListener('keydown', onKey, true);
        back.focus();
    };
    const onKey = (e) => {
        if (e.key === 'Escape') {
            e.preventDefault();
            end();
        }
    };
    close.addEventListener('click', end);
    document.addEventListener('keydown', onKey, true);
    close.focus();
};

/**
 * The Class panel of a teacher: opened and closed by its button, put after an element.
 *
 * @param {HTMLButtonElement} toggle
 * @param {HTMLElement} after
 * @param {{contextid: number}} work
 * @param {string} workkey
 * @param {function(string): void} use opens a copy in the teacher's editor
 * @param {string} [original] starter code of the example, for highlighting changes
 */
export const classPanel = async(toggle, after, work, workkey, use, original = '') => {
    const s = await loadClassStrings();
    const panel = el('div', 'filter_codelab-class');
    panel.hidden = true;
    after.after(panel);
    toggle.setAttribute('aria-expanded', 'false');
    let timer = null;
    const status = {ok: s.classworkok, error: s.classworkerror, '': s.classworknotrun, notstarted: s.classworknotstarted};
    // The chosen filter, diff toggle, projector mode and the last copies: they stay when the panel refreshes.
    let filter = 'all';
    let showDiff = false;
    let anon = anonStored();
    const numbers = anonymizer();
    let last = [];
    let waiting = [];
    const nameOf = (user) => (anon ? s.classworkstudent.replace('{$a}', String(numbers.number(user.userid)))
        : user.fullname);

    /**
     * The bar of the class: a part per status, as wide as its share; a click on a part chooses its filter.
     *
     * @param {Object<string, number>} counts
     * @returns {HTMLElement}
     */
    const statusBar = (counts) => {
        const bar = el('div', 'filter_codelab-class-bar');
        // The filter buttons under it say the same to screen readers.
        bar.setAttribute('aria-hidden', 'true');
        barParts(counts).forEach((part) => {
            const segment = el('div', `filter_codelab-class-barpart filter_codelab-class-${part.key || 'notrun'}`,
                String(part.count));
            segment.style.width = `${part.percent}%`;
            segment.title = `${status[part.key]}: ${part.count}`;
            segment.addEventListener('click', () => {
                filter = part.key;
                draw(last, waiting);
            });
            bar.append(segment);
        });
        return bar;
    };

    /**
     * The filter buttons, each with its count; the chosen one is pressed.
     *
     * @param {Object<string, number>} counts
     * @returns {HTMLElement}
     */
    const filterButtons = (counts) => {
        const group = el('div', 'btn-group btn-group-sm flex-wrap filter_codelab-class-filter');
        group.setAttribute('role', 'group');
        group.setAttribute('aria-label', s.classworkfilter);
        FILTERS.filter((key) => key !== 'notstarted' || counts.notstarted > 0 || filter === key).forEach((key) => {
            const b = button(key === 'all' ? s.classworkall : status[key], 'classfilter');
            b.dataset.filter = key;
            b.setAttribute('aria-pressed', key === filter ? 'true' : 'false');
            b.classList.toggle('active', key === filter);
            b.append(' ', el('span', 'badge bg-secondary filter_codelab-class-filtercount', String(counts[key])));
            b.addEventListener('click', () => {
                filter = key;
                draw(last, waiting);
            });
            group.append(b);
        });
        return group;
    };

    const draw = (copies, notstarted = []) => {
        last = copies;
        waiting = notstarted;
        numbers([...copies, ...notstarted]);
        // A redraw keeps the keyboard focus on the filter button that had it.
        const focused = panel.contains(document.activeElement) ? document.activeElement.dataset?.filter : undefined;
        panel.replaceChildren();
        const head = el('div', 'filter_codelab-class-head');
        const count = el('span', 'fw-bold', s.classworkcount.replace('{$a}', String(copies.length)));
        count.setAttribute('role', 'status');
        const refresh = button(s.classworkrefresh, 'classrefresh');
        refresh.addEventListener('click', load);
        const diffBtn = original ? button(s.classworkdiff, 'classdiff') : null;
        if (diffBtn) {
            diffBtn.setAttribute('aria-pressed', showDiff ? 'true' : 'false');
            diffBtn.classList.toggle('active', showDiff);
            diffBtn.addEventListener('click', () => {
                showDiff = !showDiff;
                draw(last, waiting);
            });
        }
        // Projector mode: Student 1, Student 2... instead of the names.
        const anonBtn = button(s.classworkanon, 'classanon');
        anonBtn.setAttribute('aria-pressed', anon ? 'true' : 'false');
        anonBtn.classList.toggle('active', anon);
        anonBtn.addEventListener('click', () => {
            anon = !anon;
            storeAnon(anon);
            draw(last, waiting);
            panel.querySelector('[data-action="classanon"]')?.focus();
        });
        const close = button(s.classworkclose, 'classclose');
        close.addEventListener('click', () => toggle.click());
        [count, anonBtn, diffBtn, refresh, close].filter(Boolean).forEach((b) => head.append(b));
        panel.append(head);
        if (!copies.length && !notstarted.length) {
            panel.append(el('p', 'filter_codelab-class-empty mb-0', s.classworkempty));
            return;
        }
        const counts = countByStatus(copies, notstarted);
        const filters = filterButtons(counts);
        panel.append(statusBar(counts), filters);
        if (focused !== undefined) {
            filters.querySelector(`[data-filter="${focused}"]`)?.focus();
        }
        if (filter === 'notstarted') {
            if (!notstarted.length) {
                panel.append(el('p', 'filter_codelab-class-empty mb-0', s.classworknone));
                return;
            }
            // The students without a copy: by name, or by number in the projector mode.
            const list = el('ul', 'filter_codelab-class-waiting');
            const sorted = [...notstarted].sort(anon ? (a, b) => numbers.number(a.userid) - numbers.number(b.userid)
                : (a, b) => a.fullname.localeCompare(b.fullname));
            sorted.forEach((user) => list.append(el('li', '', nameOf(user))));
            panel.append(list);
            return;
        }
        if (!copies.length) {
            panel.append(el('p', 'filter_codelab-class-empty mb-0', s.classworkempty));
            return;
        }
        const shown = filterCopies(copies, filter);
        if (!shown.length) {
            panel.append(el('p', 'filter_codelab-class-empty mb-0', s.classworknone));
            return;
        }
        const grid = el('div', 'filter_codelab-class-grid');
        shown.forEach((copy) => {
            const card = el('div', 'filter_codelab-class-card');
            card.dataset.userid = String(copy.userid);
            const top = el('div', 'filter_codelab-class-cardhead');
            const badge = el('span', `badge filter_codelab-class-${copy.status || 'notrun'}`, status[copy.status] ?? status['']);
            const time = el('span', 'filter_codelab-class-time',
                new Date(copy.timemodified * 1000).toLocaleTimeString([], {hour: '2-digit', minute: '2-digit'}));
            const name = nameOf(copy);
            top.append(el('strong', '', name), badge, time);
            const code = renderCodePre('filter_codelab-class-code', copy.code, original, showDiff, CARD_LINES);
            const tools = el('div', 'filter_codelab-class-tools');
            const large = button(s.classworkfull, 'classfull');
            large.addEventListener('click', () => showLarge(copy, s, large, original, showDiff, name));
            const open = button(s.classworkuse, 'classuse');
            open.addEventListener('click', () => use(copy.code));
            tools.append(large, open);
            card.append(top, code, tools);
            grid.append(card);
        });
        panel.append(grid);
    };

    const load = async() => {
        try {
            const result = await Ajax.call([{methodname: 'filter_codelab_get_class_work',
                args: {contextid: work.contextid, workkey}}])[0];
            if (!panel.hidden) {
                draw(result.copies, result.notstarted || []);
            }
        } catch (e) {
            panel.replaceChildren(el('p', 'text-danger mb-0', e?.message || String(e)));
        }
    };

    toggle.addEventListener('click', () => {
        const open = panel.hidden;
        panel.hidden = !open;
        toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
        clearInterval(timer);
        if (open) {
            load();
            timer = setInterval(load, REFRESH_SECONDS * 1000);
        } else {
            panel.replaceChildren();
        }
    });
};
