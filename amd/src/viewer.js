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
 * Turns CodeLab blocks into code editors. Blocks marked runnable get Run, Restore original, an input field and an
 * output panel; the reader's changes are kept in the browser (localStorage). Other blocks are shown read-only.
 *
 * @module     filter_codelab/viewer
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
import {languages, setupLanguages, browserOnlyLanguages, argumentLanguages, defaultTheme} from 'tiny_codelab/common';
import {readBlock, stdinOf, argsOf, argsFromText, setupOf, erLayoutOf, filesOf} from 'tiny_codelab/embed';
import {createEditor, resolveTheme} from 'tiny_codelab/monaco';
import {createFileTabs, mainFileName} from 'tiny_codelab/filetabs';
import {readableText} from 'tiny_codelab/hexview-lazy';
import {run} from 'tiny_codelab/runner';
import {showRunning, showResult, showError} from 'tiny_codelab/console';
import {showWebPreview} from 'tiny_codelab/webpreview';
import {available as pythonAvailable} from 'tiny_codelab/python';
import {PythonSession} from 'tiny_codelab/session';
import {fullscreenButton} from 'tiny_codelab/fullscreen';
import {addPrintCopy} from 'tiny_codelab/print';
import {settingsButton} from 'tiny_codelab/editorprefs';
import {panelLayout} from 'tiny_codelab/layout';
import {setIcon} from 'tiny_codelab/icons';
import {RemoteSession, runsInteractively, stepsInteractively} from 'tiny_codelab/remote';
import {openComplexity} from 'tiny_codelab/complexity';
import {hasSqlSchema, mountSqlSchemaPanel} from 'tiny_codelab/sqlschema';
import {watchErrors, consoleText} from 'tiny_codelab/aihint';
import {renderErrorHints} from 'tiny_codelab/errorhint';
import {classPanel, loadClassStrings, sharer, statusOf} from 'filter_codelab/classwork-lazy';
import {broadcaster, follower} from 'filter_codelab/live-lazy';
import {helpButton} from 'filter_codelab/help-lazy';
import Ajax from 'core/ajax';
import {getStrings} from 'core/str';
import {eventTypes} from 'core_filters/events';

const SELECTOR = 'pre.codelab';
// Editors are built when they come near the screen, so a page with many examples opens quickly.
const MARGIN = '300px';
// Code that reads input: the input field is open from the start.
const READS_INPUT = /\bscanf\s*\(|\bgetchar\s*\(|\bfgets\s*\(|\bcin\s*>>|\binput\s*\(|ReadLine\s*\(|\bScanner\b/;
const STORE = 'filter_codelab';

const seen = new WeakSet();
let initialised = false;
let observer = null;
let strings = null;
let counter = 0;
// Settings of the in-browser runtimes (tiny_codelab\local\runtime::config()).
let config = {pyodide: '', interactive: [], flowchart: false, flowchartc: false};
// The class view: the context of the page, whether the user sends their copies and whether they see the class.
let work = {contextid: 0, share: false, view: false};
// The tutor character (local_labtutor): its settings, or null when it is off on this page.
let tutor = null;

/**
 * Strings of the viewer, loaded once.
 *
 * @returns {Promise<Object<string, string>>}
 */
const loadStrings = async() => {
    if (!strings) {
        const keys = ['run', 'reset', 'copy', 'copied', 'input', 'args', 'output', 'editedcopy', 'step', 'stop', 'fullscreen',
            'exitfullscreen', 'toggletheme', 'complexity', 'flowchart', 'flowchartwarnings', 'flowchartfailed', 'filescount',
            'filetext', 'safemode', 'sqlschema', 'sqlstep', 'sqlplan', 'sqltxn', 'relalg', 'panelbottom', 'panelside',
            'panelresize']
            .concat(Object.keys(languages).map((lang) => `lang_${lang}`));
        const values = await getStrings(keys.map((key) => ({key, component: 'tiny_codelab'})));
        strings = Object.fromEntries(keys.map((key, i) => [key, values[i]]));
    }
    return strings;
};

/**
 * A short hash of the original code, so a saved copy is dropped when the teacher changes the example.
 *
 * @param {string} text
 * @returns {string}
 */
const hash = (text) => {
    let h = 5381;
    for (let i = 0; i < text.length; i++) {
        h = ((h * 33) ^ text.charCodeAt(i)) % 4294967296; // eslint-disable-line no-bitwise
    }
    return h.toString(36);
};

/**
 * Storage of the reader's copy; localStorage may be unavailable (private mode), then nothing is kept.
 *
 * @param {string} key
 * @returns {{get: function(): ?string, set: function(string): void, remove: function(): void}}
 */
const storage = (key) => ({
    get: () => {
        try {
            return window.localStorage.getItem(key);
        } catch (e) {
            return null;
        }
    },
    set: (value) => {
        try {
            window.localStorage.setItem(key, value);
        } catch (e) {
            // Full or not allowed: the copy is simply not kept.
        }
    },
    remove: () => {
        try {
            window.localStorage.removeItem(key);
        } catch (e) {
            // Not allowed.
        }
    },
});

/**
 * A button of the toolbar.
 *
 * @param {string} text
 * @param {string} action
 * @param {string} style btn-primary or btn-secondary
 * @returns {HTMLButtonElement}
 */
const button = (text, action, style = 'btn-secondary') => {
    const b = document.createElement('button');
    b.type = 'button';
    b.className = `btn ${style} btn-sm`;
    b.dataset.action = action;
    b.textContent = text;
    return b;
};

/**
 * How an example runs: Python in the browser, or on the interactive server (C and C++ also step by step), or on Jobe.
 *
 * @param {Object} block
 * @returns {{browser: boolean, remote: boolean, step: boolean, flowchart: boolean}}
 */
const runModes = (block) => {
    // Python runs in the browser when it can: input() asks while the program runs, Step goes line by line.
    const browser = block.run && block.lang === 'python' && config.pyodide !== '' && pythonAvailable();
    // C, C++, Java and C# run on the interactive server when the site has one: the input is typed while they run.
    const remote = block.run && runsInteractively(config.interactive, block.lang);
    // Python and C as a flowchart, drawn by the algorithm plugins when the site has them (tiny_algorithm 2.13 or newer, for
    // C 2.50 or newer).
    const flowchart = Boolean({python: config.flowchart, c: config.flowchartc}[block.lang]);
    // MySQL with hidden CREATE TABLE setup, or runnable SQL where students can inspect/edit tables & ER diagram.
    const sqlschema = block.lang === 'mysql' && (block.run || hasSqlSchema(block.setup) || hasSqlSchema(block.code));
    // The run time against n, measured by the CodeLab runner (tiny_codelab 1.57); Python in the browser counts lines.
    const measure = block.run && !browser && (config.measure || []).includes(block.lang);
    return {browser, remote, measure, step: browser || (remote && stepsInteractively(config.interactive, block.lang)),
        flowchart, sqlschema};
};

/**
 * The links of the CodeLens above main: the same as the Run and Step buttons of the toolbar.
 *
 * @param {boolean} runs whether the example runs
 * @param {function(): void} run what the Run button does
 * @param {?HTMLButtonElement} stepButton the Step button, null where the example does not step
 * @returns {?{run: function(): void, step: ?function(): void}}
 */
const lensFor = (runs, run, stepButton) => (runs ? {run, step: stepButton ? () => stepButton.click() : null} : null);

/**
 * The session of an example that does not run on Jobe, with its buttons wired: Step, Stop and their states.
 *
 * @param {Object} modes of runModes()
 * @param {Object} options
 * @param {Object} options.block
 * @param {import('tiny_codelab/monaco').CodeEditor} options.editor
 * @param {HTMLElement} options.panel
 * @param {HTMLElement} options.vars
 * @param {HTMLTextAreaElement} options.stdin
 * @param {Object<string, HTMLButtonElement|null>} options.buttons
 * @param {function(): string} options.program main program source
 * @param {function(): Array<{name: string, text: string}>} options.files the files as the reader has them now
 * @param {function(): string[]} [options.args] the command line arguments as the reader has them now
 * @param {?function(): void} [options.onStep] called before starting a step session
 * @returns {PythonSession|RemoteSession|null}
 */
const sessionFor = (modes, {block, editor, panel, vars, stdin, buttons, program, files, args = null,
    onStep = null}) => {
    if (!modes.browser && !modes.remote) {
        return null;
    }
    const {runButton, stepButton, stopButton, resetButton, safeButton} = buttons;
    let safeOn = false;
    safeButton?.addEventListener('click', () => {
        safeOn = !safeOn;
        safeButton.setAttribute('aria-pressed', String(safeOn));
        safeButton.classList.toggle('btn-info', safeOn);
        safeButton.classList.toggle('btn-secondary', !safeOn);
    });
    const onState = (state) => {
        runButton.disabled = state === 'running';
        if (stepButton) {
            stepButton.disabled = state === 'running';
        }
        stopButton.hidden = state === 'idle';
        resetButton.disabled = state !== 'idle';
    };
    // Explanations of Python, Java and C# errors under the console (tiny_codelab/errorhint), not in blocks without typing
    // help (noassist).
    const errorHints = !block.noassist;
    const session = modes.browser
        ? new PythonSession({base: config.pyodide, editor, panel, vars, onState, files, args, errorHints})
        : new RemoteSession({lang: block.lang, program, panel, onState, editor, vars,
            setup: () => block.setup, files, args, compiler: () => block.compiler || '', std: () => block.std || '',
            sanitize: () => safeOn, errorHints});
    stepButton?.addEventListener('click', () => {
        if (session.state === 'paused') {
            session.step();
        } else if (session.state === 'idle') {
            onStep?.();
            session.start(true, stdin.value);
        }
    });
    stopButton.addEventListener('click', () => session.stop());
    return session;
};

/**
 * The files of an example (tiny_codelab 1.22) under its input, closed: the reader can read and change them, and Reset
 * gives them back. Python in the browser writes them into the working folder before each run.
 *
 * @param {Object<string, string>} s strings
 * @param {Array<{name: string, text: string}>} files of the block
 * @param {string} id prefix of the ids of the text areas
 * @returns {{root: HTMLElement, values: function(): Array<{name: string, text: string}>, reset: function(): void}}
 */
export const filesBox = (s, files, id) => {
    const root = document.createElement('details');
    root.className = 'filter_codelab-files';
    const summary = document.createElement('summary');
    summary.textContent = s.filescount.replace('{$a}', files.length);
    root.append(summary);
    const areas = files.map((file, i) => {
        const label = document.createElement('label');
        label.className = 'filter_codelab-filename font-monospace';
        label.htmlFor = `${id}_file${i}`;
        label.textContent = file.name;
        const area = document.createElement('textarea');
        area.id = label.htmlFor;
        area.className = 'form-control font-monospace';
        area.rows = Math.min(8, Math.max(2, file.text.split('\n').length));
        area.spellcheck = false;
        area.value = file.text;
        area.setAttribute('aria-label', s.filetext.replace('{$a}', file.name));
        root.append(label, area);
        return area;
    });
    return {
        root,
        values: () => files.map((file, i) => ({name: file.name, text: areas[i].value})),
        reset: () => files.forEach((file, i) => {
            areas[i].value = file.text;
        }),
    };
};

/**
 * How the run time of an example is measured on the CodeLab runner (tiny_codelab/complexity).
 *
 * @param {Object} modes of runModes()
 * @param {Object} block
 * @param {{files: function(): Array, args: function(): string[]}} current the files and the arguments as the reader has them
 * @returns {?Object} null when the lines are counted in the browser, or nothing is measured
 */
const timedOptions = (modes, block, current) => (modes.measure ? {lang: block.lang, contextid: M.cfg.contextid,
    compiler: block.compiler, std: block.std, ...current} : null);

/**
 * The complexity panel under the variables, opened and closed by its button.
 *
 * @param {?HTMLButtonElement} toggle none when the example has no complexity
 * @param {HTMLElement} after the panel is put after this element
 * @param {function(): string} program the main program
 * @param {?Object} timed measure the time on the CodeLab runner (tiny_codelab 1.57); null: count the lines of Python here
 */
const complexityPanel = (toggle, after, program, timed) => {
    if (!toggle) {
        return;
    }
    const panel = document.createElement('div');
    panel.className = 'tiny_codelab-cx';
    panel.hidden = true;
    after.after(panel);
    toggle.setAttribute('aria-expanded', 'false');
    toggle.addEventListener('click', () => {
        if (!panel.hidden) {
            panel.replaceChildren();
            panel.hidden = true;
            toggle.setAttribute('aria-expanded', 'false');
            return;
        }
        toggle.setAttribute('aria-expanded', 'true');
        openComplexity(panel, {base: config.pyodide, code: program, timed,
            onClose: () => toggle.setAttribute('aria-expanded', 'false')});
    });
};

/**
 * The flowchart of a Python or C example (tiny_algorithm: code to diagram, and its runner with Step and the watch;
 * the generated code panel is hidden since the CodeLab editor already shows the code), under the editor; made again
 * from the current code each time it is opened. The modules of the algorithm plugins are loaded only then, so CodeLab
 * works without them.
 *
 * @param {?HTMLButtonElement} toggle none when the example has no flowchart or the site has no tiny_algorithm
 * @param {HTMLElement} after the panel goes after this element
 * @param {Object} editor
 * @param {string} lang python or c
 * @param {Object<string, string>} s strings
 */
const flowchartPanel = (toggle, after, editor, lang, s) => {
    if (!toggle) {
        return;
    }
    const panel = document.createElement('div');
    panel.className = 'filter_codelab-flowchart';
    panel.hidden = true;
    after.after(panel);
    toggle.setAttribute('aria-expanded', 'false');
    toggle.addEventListener('click', async() => {
        if (!panel.hidden) {
            panel.replaceChildren();
            panel.hidden = true;
            toggle.setAttribute('aria-expanded', 'false');
            return;
        }
        panel.hidden = false;
        toggle.setAttribute('aria-expanded', 'true');
        try {
            const [codeimport, runner, langstrings] = await Promise.all([
                lang === 'c' ? import('tiny_algorithm/codeimport_c-lazy') : import('tiny_algorithm/codeimport'),
                import('tiny_algorithm/runner'), import('tiny_algorithm/langstrings')]);
            await langstrings.load();
            const {program, warnings} = lang === 'c' ? codeimport.importCFamily(editor.getValue(), {name: 'C'}) :
                codeimport.importPython(editor.getValue(), {name: 'Python'});
            panel.replaceChildren();
            if (warnings.length) {
                const note = document.createElement('div');
                note.className = 'filter_codelab-flowchart-note small mb-1';
                note.textContent = s.flowchartwarnings.replace('{$a}', [...new Set(warnings.map((w) => w.line))].join(', '));
                panel.append(note);
            }
            const host = document.createElement('div');
            host.className = 'tiny_algorithm-viewer-host';
            panel.append(host);
            new runner.AlgorithmRunner(host, program, {lang: document.documentElement.lang, showCode: false});
        } catch (e) {
            const error = document.createElement('div');
            error.className = 'text-danger small';
            error.textContent = s.flowchartfailed.replace('{$a}', e?.message || String(e));
            panel.replaceChildren(error);
        }
    });
};

/**
 * The SELECT of a MySQL example step by step (tiny_codelab/sqlstep), toggled by its button; every opening runs the
 * steps of the code as it is then.
 *
 * @param {?HTMLButtonElement} toggle none when the example is not MySQL or does not run
 * @param {HTMLElement} after the panel goes after this element
 * @param {Object} options
 * @param {Object} options.block
 * @param {function(): string} options.getMain
 */
const sqlStepPanel = (toggle, after, {block, getMain}) => {
    if (!toggle) {
        return;
    }
    const panel = document.createElement('div');
    panel.className = 'tiny_codelab-sqlstep-panel tiny_codelab-sqlsteps-panel';
    panel.hidden = true;
    after.after(panel);
    toggle.setAttribute('aria-expanded', 'false');
    toggle.addEventListener('click', async() => {
        const open = panel.hidden;
        panel.hidden = !open;
        toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
        if (open) {
            const {showSqlSteps} = await import('tiny_codelab/sqlstep');
            await showSqlSteps(panel, {code: getMain(), setup: block.setup || '', contextid: M.cfg.contextid});
        }
    });
};

/**
 * The plan of the SELECT of a MySQL example (tiny_codelab/sqlplan), toggled by its button; every opening analyses the
 * code as it is then.
 *
 * @param {?HTMLButtonElement} toggle
 * @param {HTMLElement} after
 * @param {Object} options
 * @param {Object} options.block
 * @param {function(): string} options.getMain
 */
const sqlPlanPanel = (toggle, after, {block, getMain}) => {
    if (!toggle) {
        return;
    }
    const panel = document.createElement('div');
    panel.className = 'tiny_codelab-sqlstep-panel tiny_codelab-sqlplan-panel';
    panel.hidden = true;
    after.after(panel);
    toggle.setAttribute('aria-expanded', 'false');
    toggle.addEventListener('click', async() => {
        const open = panel.hidden;
        panel.hidden = !open;
        toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
        if (open) {
            const {showSqlPlan} = await import('tiny_codelab/sqlplan');
            await showSqlPlan(panel, {code: getMain(), setup: block.setup || '', contextid: M.cfg.contextid});
        }
    });
};

/**
 * Two sessions on one database for transactions (tiny_codelab/sqltxn), toggled by its button; the panel is built once
 * and keeps its sessions while it is hidden.
 *
 * @param {?HTMLButtonElement} toggle
 * @param {HTMLElement} after
 * @param {Object} options
 * @param {Object} options.block
 */
const sqlTxnPanel = (toggle, after, {block}) => {
    if (!toggle) {
        return;
    }
    const panel = document.createElement('div');
    panel.className = 'tiny_codelab-sqlstep-panel tiny_codelab-sqltxn-panel';
    panel.hidden = true;
    after.after(panel);
    toggle.setAttribute('aria-expanded', 'false');
    let mounted = false;
    toggle.addEventListener('click', async() => {
        const open = panel.hidden;
        panel.hidden = !open;
        toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
        if (open && !mounted) {
            mounted = true;
            const {mountSqlTxn} = await import('tiny_codelab/sqltxn');
            await mountSqlTxn(panel, {setup: block.setup || '', contextid: M.cfg.contextid});
        }
    });
};

/**
 * Relational algebra to SQL (tiny_codelab/relalg), toggled by its button; the panel is built once.
 *
 * @param {?HTMLButtonElement} toggle
 * @param {HTMLElement} after
 * @param {Object} options
 * @param {Object} options.block
 * @param {function(): string} options.getMain
 */
const relAlgPanel = (toggle, after, {block, getMain}) => {
    if (!toggle) {
        return;
    }
    const panel = document.createElement('div');
    panel.className = 'tiny_codelab-sqlstep-panel tiny_codelab-relalg-panel';
    panel.hidden = true;
    after.after(panel);
    toggle.setAttribute('aria-expanded', 'false');
    let mounted = false;
    toggle.addEventListener('click', async() => {
        const open = panel.hidden;
        panel.hidden = !open;
        toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
        if (open && !mounted) {
            mounted = true;
            const {mountRelAlg} = await import('tiny_codelab/relalg');
            await mountRelAlg(panel, {setup: block.setup || '', getCode: getMain, contextid: M.cfg.contextid});
        }
    });
};

/**
 * The SQL schema, sample-rows and ER diagram panel of a MySQL example, toggled by the Tables button.
 *
 * @param {?HTMLButtonElement} toggle none when the example is not MySQL
 * @param {HTMLElement} after the panel goes after this element
 * @param {Object} options
 * @param {Object} options.block
 * @param {Object} options.editor
 * @param {function(): string} options.getMain
 * @param {number} options.index
 */
const tablesPanel = (toggle, after, {block, editor, getMain, index}) => {
    if (!toggle) {
        return;
    }
    const panel = document.createElement('div');
    panel.className = 'tiny_codelab-sqlschema';
    panel.hidden = true;
    after.after(panel);
    toggle.setAttribute('aria-expanded', 'false');
    let controller = null;
    toggle.addEventListener('click', async() => {
        if (!panel.hidden) {
            panel.hidden = true;
            toggle.setAttribute('aria-expanded', 'false');
            return;
        }
        panel.hidden = false;
        toggle.setAttribute('aria-expanded', 'true');
        if (!controller) {
            controller = await mountSqlSchemaPanel(panel, {
                setup: block.setup || '',
                getCode: getMain,
                editor,
                editable: Boolean(block.run),
                erlayout: block.erlayout || '',
                storageKey: workKeyOf(block, index),
            });
        } else {
            controller.refresh();
        }
    });
};

/**
 * The class view of an example: a student sends the changed copy and the result of each run and may ask for help
 * (filter_codelab/help); a teacher gets the Class button and panel (filter_codelab/classwork).
 *
 * @param {Object} block
 * @param {number} index place of the example on the page
 * @param {Object} parts
 * @param {Object} parts.editor
 * @param {?HTMLElement} parts.panel console
 * @param {HTMLElement} parts.toolbar
 * @param {HTMLElement} parts.before the toolbar element the Class button goes before
 * @param {HTMLElement} parts.host the editor's element; the panel goes after it
 */
const classWork = async(block, index, {editor, panel, toolbar, before, host}) => {
    if (!block.run || !work.contextid || (!work.share && !work.view)) {
        return;
    }
    const workkey = workKeyOf(block, index);
    if (work.share) {
        const send = sharer(work, workkey, block.code);
        // Not while the student follows the teacher (the editor then shows the teacher's code).
        editor.onChange((value) => !editor.following && send(value));
        // The result of each run, when the console shows its end.
        new MutationObserver(() => {
            const status = statusOf(panel);
            if (status) {
                send(editor.getValue(), status);
            }
        }).observe(panel, {childList: true, subtree: true, attributes: true, attributeFilter: ['class']});
        const request = (await loadMyWork()).help.get(workkey);
        await helpButton({toolbar, before, host, contextid: work.contextid, workkey, request, flush: send.flush});
    }
    if (work.view) {
        const cs = await loadClassStrings();
        const toggle = button(cs.classwork, 'classwork');
        toolbar.insertBefore(toggle, before);
        await classPanel(toggle, host, work, workkey, (code) => editor.setValue(code), block.code);
    }
};

/**
 * Follow the teacher (filter_codelab/live): the teacher's button Broadcast live, or the students' offer to follow.
 *
 * @param {Object} block
 * @param {number} index place of the example on the page
 * @param {Object} parts
 * @param {HTMLElement} parts.viewer
 * @param {HTMLElement} parts.toolbar
 * @param {HTMLElement} parts.before the toolbar element the button goes before
 * @param {HTMLElement} parts.main the code column (the bar of the students goes before it)
 * @param {Object} parts.editor
 * @param {function(): string} parts.getMain
 * @param {?Object} parts.tabs the file tabs, if any
 */
const liveFor = (block, index, {viewer, toolbar, before, main, editor, getMain, tabs}) => {
    if (!work.contextid || (!work.broadcast && !work.follow)) {
        return;
    }
    const args = {editor, getMain, contextid: work.contextid, workkey: workKeyOf(block, index)};
    if (work.broadcast) {
        broadcaster({toolbar, before, ...args});
    } else {
        follower({viewer, before: main, showMain: () => tabs?.select(0), editable: !!block.run, ...args});
    }
};

/**
 * The SQL tools of MySQL examples that run: a SELECT step by step (tiny_codelab/sqlstep), its plan (sqlplan), two
 * sessions on one database (sqltxn) and relational algebra (relalg).
 *
 * @param {Object<string, string>} s strings
 * @param {boolean} on whether the example is MySQL and runs
 * @returns {{sqlstepButton: ?HTMLButtonElement, sqlplanButton: ?HTMLButtonElement, sqltxnButton: ?HTMLButtonElement,
 *     relalgButton: ?HTMLButtonElement}}
 */
const sqlToolButtons = (s, on) => ({
    sqlstepButton: on ? button(s.sqlstep, 'sqlstep') : null,
    sqlplanButton: on ? button(s.sqlplan, 'sqlplan') : null,
    sqltxnButton: on ? button(s.sqltxn, 'sqltxn') : null,
    relalgButton: on ? button(s.relalg, 'relalg') : null,
});

/**
 * The buttons of a viewer's toolbar: Run and Restore original for examples that run, Step where it runs step by step,
 * Stop for Python in the browser and the interactive server, and Copy. Restore original and Copy show icons.
 *
 * @param {Object} s strings
 * @param {boolean} runs
 * @param {Object} modes of runModes()
 * @param {string} [lang]
 * @returns {Object<string, HTMLButtonElement|null>}
 */
const toolbarButtons = (s, runs, modes, lang = '') => {
    const stopButton = modes.browser || modes.remote ? button(s.stop, 'stop', 'btn-danger') : null;
    if (stopButton) {
        stopButton.hidden = true;
    }
    const safeButton = modes.remote && (lang === 'c' || lang === 'cpp') ? button(s.safemode, 'safemode') : null;
    if (safeButton) {
        safeButton.setAttribute('aria-pressed', 'false');
    }
    return {
        runButton: runs ? button(s.run, 'run', 'btn-primary') : null,
        stepButton: modes.step ? button(s.step, 'step') : null,
        safeButton,
        // Lines run (Python in the browser) or the run time (CodeLab runner) against n (tiny_codelab/complexity).
        complexityButton: modes.browser || modes.measure ? button(s.complexity, 'complexity') : null,
        flowchartButton: modes.flowchart ? button(s.flowchart, 'flowchart') : null,
        tablesButton: modes.sqlschema ? button(s.sqlschema, 'tables') : null,
        ...sqlToolButtons(s, modes.sqlschema && runs),
        stopButton,
        resetButton: runs ? setIcon(button('', 'reset'), 'reset', s.reset) : null,
        copyButton: setIcon(button('', 'copy'), 'copy', s.copy),
    };
};

/**
 * Which example of the page a copy belongs to: its id (tiny_codelab 1.18, stable when examples are added or moved) or,
 * for older blocks, its place on the page; and a hash of its code, so a copy is dropped when the teacher changes it.
 *
 * @param {Object} block
 * @param {number} index place of the example on the page
 * @returns {string}
 */
const workKeyOf = (block, index) => (block.id ? `id_${block.id}_${hash(block.code)}` : `w${index}_${hash(block.code)}`);

/** The reader's copies and requests for help on the server (filter_codelab_get_my_work), asked for once per page. */
let myWork = null;

/**
 * The reader's copies and requests for help on the server, by work key.
 *
 * @returns {Promise<{copies: Map<string, {code: string, timemodified: number}>, help: Map<string, Object>}>}
 */
const loadMyWork = () => {
    if (!myWork) {
        const none = {copies: new Map(), help: new Map()};
        myWork = (!work.share || !work.contextid) ? Promise.resolve(none)
            : Ajax.call([{methodname: 'filter_codelab_get_my_work', args: {contextid: work.contextid}}])[0]
                .then((result) => ({
                    copies: new Map(result.copies.map((c) => [c.workkey, c])),
                    help: new Map(result.help.map((h) => [h.workkey, h])),
                }))
                .catch(() => none);
    }
    return myWork;
};

/**
 * The reader's saved copy of an example: from the browser, or from the server when that one is newer (the same copy
 * on another computer or phone). An older copy kept under the place of the example moves to its id once.
 *
 * @param {Object} block
 * @param {number} index
 * @returns {Promise<{store: Object, time: Object, saved: ?string}>} the copy and the storage of the copy and of its time
 */
const savedCopy = async(block, index) => {
    const page = `${STORE}:${window.location.pathname}${window.location.search}`;
    const store = storage(`${page}:${block.id ? 'id-' + block.id : index}:${hash(block.code)}`);
    const time = storage(`${page}:${block.id ? 'id-' + block.id : index}:${hash(block.code)}:t`);
    if (!block.run) {
        return {store, time, saved: null};
    }
    let saved = store.get();
    if (saved === null && block.id) {
        const old = storage(`${page}:${index}:${hash(block.code)}`);
        saved = old.get();
        if (saved !== null) {
            const oldTime = storage(`${page}:${index}:${hash(block.code)}:t`);
            store.set(saved);
            time.set(oldTime.get() || String(Date.now()));
            old.remove();
            oldTime.remove();
        }
    }
    // A block that got its id later: the copy may still be on the server under its place on the page.
    const mine = (await loadMyWork()).copies;
    const server = mine.get(workKeyOf(block, index)) || (block.id ? mine.get(workKeyOf({code: block.code}, index)) : null);
    if (server && server.code !== '' && server.code !== saved &&
            (saved === null || server.timemodified * 1000 > Number(time.get() || 0))) {
        saved = server.code;
        store.set(saved);
        time.set(String(server.timemodified * 1000));
    }
    return {store, time, saved};
};

/**
 * AI help after an error in the console, when the site allows it on this page (tiny_codelab 1.17).
 *
 * @param {Object} block the example
 * @param {?HTMLElement} panel its console
 * @param {function(): string} getCode returns the main program text
 */
const aiHelp = (block, panel, getCode) => {
    if (panel && config.aihints && config.contextid) {
        watchErrors(panel, {contextid: config.contextid, lang: () => block.lang, code: getCode});
    }
};

/**
 * The tutor character (local_labtutor) beside an example that runs, when the site has the plugin and it is on for this
 * page. It gets the program and the console text and answers with hints, never with the solution.
 *
 * @param {Object} block the example
 * @param {?HTMLElement} panel its console
 * @param {HTMLElement} host where the tutor is mounted
 * @param {{getCode: function(): string, task: string, isFresh: function(): boolean}} source the program, task and run freshness
 */
const addTutor = async(block, panel, host, {getCode, task, isFresh}) => {
    if (!tutor || !panel || block.noassist || !block.run) {
        return;
    }
    try {
        const {mount: mountTutor} = await import('local_labtutor/avatar');
        await mountTutor(host, {
            contextid: tutor.contextid,
            kind: 'codelab',
            name: tutor.name,
            ai: tutor.ai,
            openquiz: tutor.openquiz || '',
            speech: Boolean(tutor.speech),
            speechlang: tutor.speechlang || '',
            lang: () => block.lang,
            getTask: () => task,
            getWork: getCode,
            getProblem: () => (isFresh() ? consoleText(panel) : ''),
            // A run without an error does not mean that the exercise is solved, so only an error is reported.
            getOutcome: () => (isFresh() && statusOf(panel) === 'error' ? 'error' : ''),
            // What the rules of CodeLab already know about the error of the last run (no AI).
            explain: () => (isFresh() ? renderErrorHints(consoleText(panel), {lang: block.lang, lines: false}) : null),
        });
    } catch (e) {
        // The tutor is an extra: without its module the example works as before.
    }
};

/**
 * The text of the exercise of an example: its data-codelab-task, or the paragraph before it.
 *
 * @param {HTMLElement} pre the source block
 * @returns {string}
 */
const taskOf = (pre) => {
    const explicit = pre.getAttribute('data-codelab-task');
    if (explicit) {
        return explicit.trim();
    }
    const before = pre.previousElementSibling;
    return before && /^(P|H[1-6]|DIV)$/.test(before.tagName) && !before.querySelector('pre, .filter_codelab-viewer')
        ? before.textContent.trim().slice(0, 1500) : '';
};

/**
 * The input and the console of an example that runs, added to its viewer.
 *
 * @param {Object<string, string>} s strings
 * @param {Object} block of readBlock
 * @param {string} id prefix of the ids
 * @param {HTMLElement} viewer
 * @returns {{stdin: HTMLTextAreaElement, args: ?HTMLTextAreaElement, panel: HTMLElement}}
 */
const runArea = (s, block, id, viewer) => {
    const details = document.createElement('details');
    details.className = 'filter_codelab-stdin';
    details.open = block.stdin !== '' || block.args !== '' || READS_INPUT.test(block.code);
    details.hidden = setupLanguages.includes(block.lang) || browserOnlyLanguages.includes(block.lang);
    const summary = document.createElement('summary');
    summary.textContent = s.input;
    const stdin = document.createElement('textarea');
    stdin.id = `${id}_stdin`;
    stdin.className = 'form-control font-monospace';
    stdin.rows = 3;
    stdin.spellcheck = false;
    stdin.setAttribute('aria-label', s.input);
    stdin.value = block.stdin;
    details.append(summary, stdin);
    // The command line arguments, one per line (tiny_codelab 1.52): C, C++, Java, C#, Python and the others of the runner.
    let args = null;
    if (argumentLanguages.includes(block.lang)) {
        const label = document.createElement('label');
        label.className = 'form-label mb-1 mt-2';
        label.htmlFor = `${id}_args`;
        label.textContent = s.args;
        args = document.createElement('textarea');
        args.id = `${id}_args`;
        args.className = 'form-control font-monospace';
        args.rows = 2;
        args.spellcheck = false;
        args.value = block.args;
        details.append(label, args);
    }
    const panel = document.createElement('div');
    panel.className = 'tiny_codelab-console filter_codelab-console';
    // A scrolling region reachable by the keyboard, not live: tiny_codelab (1.20) reads the end of a run with the
    // start of its output in a live region next to it, instead of every line while it is written.
    panel.setAttribute('role', 'region');
    panel.tabIndex = 0;
    panel.setAttribute('aria-label', s.output);
    panel.hidden = true;
    viewer.append(details, panel);
    return {stdin, args, panel};
};

/**
 * Wire Restore original and debounced local copy saving for a runnable example.
 *
 * @param {Object} args
 * @param {Object} args.block
 * @param {import('tiny_codelab/monaco').CodeEditor} args.editor
 * @param {?Object} args.tabs
 * @param {HTMLTextAreaElement} args.stdin
 * @param {?HTMLTextAreaElement} args.argsField the command line arguments
 * @param {HTMLButtonElement} args.resetButton
 * @param {Object} args.store
 * @param {Object} args.time
 * @param {HTMLElement} args.note
 */
const wireResetAndSave = ({block, editor, tabs, stdin, argsField, resetButton, store, time, note}) => {
    resetButton.addEventListener('click', () => {
        if (tabs) {
            tabs.reset();
            tabs.setMain(block.code);
        } else {
            editor.setValue(block.code);
        }
        stdin.value = block.stdin;
        if (argsField) {
            argsField.value = block.args;
        }
        store.remove();
        time.remove();
        note.hidden = true;
    });
    let timer = null;
    const onMainEdited = (value) => {
        if (editor.following) {
            // The teacher's code while following is not the reader's copy.
            return;
        }
        clearTimeout(timer);
        timer = setTimeout(() => {
            if (value === block.code) {
                store.remove();
                time.remove();
                note.hidden = true;
            } else {
                store.set(value);
                time.set(String(Date.now()));
                note.hidden = false;
            }
        }, 500);
    };
    if (tabs) {
        tabs.onMainChange(onMainEdited);
    } else {
        editor.onChange(onMainEdited);
    }
};

/**
 * Hide the raw <pre> source, stdin, setup and companion file blocks once the interactive viewer is ready.
 *
 * @param {HTMLElement} pre
 * @param {Object} block
 */
const hideSourceBlocks = (pre, block) => {
    pre.hidden = true;
    const stdinEl = stdinOf(pre);
    if (stdinEl) {
        stdinEl.hidden = true;
    }
    const argsEl = argsOf(pre);
    if (argsEl) {
        argsEl.hidden = true;
    }
    const setupEl = setupOf(pre);
    if (setupEl) {
        setupEl.hidden = true;
    }
    const erLayoutEl = erLayoutOf(pre);
    if (erLayoutEl) {
        erLayoutEl.hidden = true;
    }
    if (block.files.length) {
        filesOf(pre).forEach((f) => {
            f.element.hidden = true;
        });
    }
};

/**
 * Build the viewer of one block in place of the pre element.
 *
 * @param {HTMLElement} pre
 * @param {number} index position of the block on the page
 */
const build = async(pre, index) => {
    const s = await loadStrings();
    const block = readBlock(pre);
    const id = `filter_codelab_${++counter}`;
    const langName = s[`lang_${block.lang}`];
    const {store, time, saved} = await savedCopy(block, index);

    const userTheme = storage('codelab_theme').get();
    let initialTheme = 'vs';
    if (block.theme && block.theme !== defaultTheme) {
        initialTheme = resolveTheme(block.theme);
    } else if (userTheme && (userTheme === 'vs' || userTheme === 'vs-dark' || userTheme === 'hc-black')) {
        initialTheme = userTheme;
    } else {
        initialTheme = resolveTheme(config.theme || 'auto');
    }

    const viewer = document.createElement('div');
    viewer.className = 'filter_codelab-viewer';
    if (initialTheme === 'vs-dark' || initialTheme === 'hc-black') {
        viewer.classList.add('filter_codelab-dark');
    }
    viewer.setAttribute('role', 'group');
    viewer.setAttribute('aria-label', langName);

    const toolbar = document.createElement('div');
    toolbar.className = 'filter_codelab-toolbar';
    const badge = document.createElement('span');
    badge.className = 'filter_codelab-lang';
    badge.textContent = langName;
    toolbar.append(badge);
    const modes = runModes(block);
    const buttons = toolbarButtons(s, block.run, modes, block.lang);
    const {runButton, stepButton, safeButton, complexityButton, flowchartButton, tablesButton, sqlstepButton, sqlplanButton,
        sqltxnButton, relalgButton, stopButton, resetButton, copyButton} = buttons;
    // Run, Step and Stop on the left; the tools (restore, copy, theme, full screen) as icons on the right, so the bar
    // fits one row on a phone.
    const spacer = document.createElement('span');
    spacer.className = 'filter_codelab-spacer';
    [runButton, stepButton, safeButton, complexityButton, flowchartButton, tablesButton, sqlstepButton, sqlplanButton,
        sqltxnButton, relalgButton, stopButton, spacer, resetButton, copyButton].filter(Boolean).forEach((b) => toolbar.append(b));
    const note = document.createElement('span');
    note.className = 'filter_codelab-note';
    note.textContent = s.editedcopy;
    note.hidden = saved === null;
    toolbar.append(note);

    const host = document.createElement('div');
    host.className = 'filter_codelab-editor';
    // The code column: the editor with its file tabs; the panels after it go below or beside it (tiny_codelab/layout).
    const main = document.createElement('div');
    main.className = 'filter_codelab-main';
    main.append(host);
    viewer.append(toolbar, main);
    const vars = document.createElement('div');
    vars.className = 'tiny_codelab-vars';
    vars.hidden = true;
    // Empty and hidden where the example does not step; the complexity panel goes after it.
    viewer.append(vars);

    const {stdin, args: argsField, panel} = block.run ? runArea(s, block, id, viewer) : {stdin: null, args: null, panel: null};

    hideSourceBlocks(pre, block);
    pre.after(viewer);

    let editor = null;
    let tabs = null;
    let session = null;
    let lastRun = null;
    const getMain = () => (tabs ? tabs.getMain() : editor.getValue());
    const getFiles = () => (tabs ? tabs.getFiles() : []);
    const getArgs = () => (argsField ? argsFromText(argsField.value) : []);
    // The console belongs to the program of the last run: after a change in any of its files it is out of date.
    const programKey = () => JSON.stringify([getMain().trim(), getFiles()]);
    const markRun = () => {
        lastRun = programKey();
    };
    const isFresh = () => lastRun !== null && programKey() === lastRun;
    const doRun = async() => {
        if (!editor || runButton.disabled) {
            return;
        }
        if (browserOnlyLanguages.includes(block.lang)) {
            // An error of the page names its file and line: a click shows that tab with the line marked.
            editor.highlightLine(null);
            markRun();
            await showWebPreview(panel, getMain(), getFiles(), {
                mainName: mainFileName(block.lang),
                onLine: (file, line) => {
                    if (tabs) {
                        editor.highlightLine(line, file);
                    } else if (file === mainFileName(block.lang)) {
                        editor.highlightLine(line);
                    }
                    editor.focus();
                },
            });
            return;
        }
        if (session) {
            if (session.state === 'paused') {
                session.resume();
            } else if (session.state === 'idle') {
                markRun();
                await session.start(false, stdin.value);
            }
            return;
        }
        runButton.disabled = true;
        await showRunning(panel);
        try {
            markRun();
            await showResult(panel, await run(block.lang, getMain(), stdin.value, M.cfg.contextid,
                getFiles(), block.compiler || '', block.std || '', getArgs()), {lang: block.lang, errorHints: !block.noassist});
        } catch (e) {
            await showError(panel, e);
        } finally {
            runButton.disabled = false;
        }
    };
    editor = await createEditor(host, {
        value: saved === null ? block.code : saved,
        lang: block.lang,
        theme: initialTheme,
        readOnly: !block.run,
        noassist: block.noassist,
        minLines: 3,
        maxLines: 30,
        label: langName,
        onRun: block.run ? doRun : null,
        // CodeLens above main: the same as the Run and Step buttons (tiny_codelab 1.51).
        lens: lensFor(block.run, doRun, stepButton),
        pyodide: block.run ? config.pyodide : '',
        breakpoints: modes.step,
        // C and C++: the standard and the compiler profile for the language service of the runner (tiny_codelab 1.28).
        build: () => ({compiler: block.compiler || '', std: block.std || ''}),
        // SQL: the tables of the hidden setup for the typing help (tiny_codelab 1.37).
        sqlSetup: () => block.setup || '',
    });
    if (block.files.length) {
        tabs = createFileTabs({
            host,
            editor,
            lang: block.lang,
            initialMain: saved === null ? block.code : saved,
            files: block.files,
            readOnlyMain: !block.run,
            readOnlyFiles: !block.run,
            label: s.filescount.replace('{$a}', block.files.length + 1),
        });
    }

    session = sessionFor(modes, {block, editor, panel, vars, stdin, buttons, program: getMain, files: getFiles,
        args: getArgs, onStep: () => {
            markRun();
            tabs?.select(0);
        }});
    complexityPanel(complexityButton, vars, getMain,
        timedOptions(modes, block, {files: getFiles, args: getArgs}));
    classWork(block, index, {editor, panel, toolbar, before: spacer, host: main});
    liveFor(block, index, {viewer, toolbar, before: spacer, main, editor, getMain, tabs});
    aiHelp(block, panel, getMain);
    addTutor(block, panel, main, {getCode: getMain, task: taskOf(pre), isFresh});
    flowchartPanel(flowchartButton, main, editor, block.lang, s);
    tablesPanel(tablesButton, main, {block, editor, getMain, index});
    sqlStepPanel(sqlstepButton, main, {block, getMain});
    sqlPlanPanel(sqlplanButton, main, {block, getMain});
    sqlTxnPanel(sqltxnButton, main, {block});
    relAlgPanel(relalgButton, main, {block, getMain});
    const themeButton = setIcon(button('', 'theme'), 'theme', s.toggletheme);
    let currentTheme = initialTheme;
    themeButton.addEventListener('click', () => {
        currentTheme = currentTheme === 'vs' ? 'vs-dark' : 'vs';
        editor.setTheme(currentTheme);
        if (currentTheme === 'vs-dark' || currentTheme === 'hc-black') {
            viewer.classList.add('filter_codelab-dark');
        } else {
            viewer.classList.remove('filter_codelab-dark');
        }
        storage('codelab_theme').set(currentTheme);
    });
    // An example with panels (Run, Step) chooses where they are: below or beside the code, as in VS Code.
    if (block.run || modes.step) {
        const layout = panelLayout({root: viewer, main, className: 'btn btn-secondary btn-sm',
            labels: {bottom: s.panelbottom, side: s.panelside, resize: s.panelresize}});
        layout.buttons.forEach((b) => toolbar.insertBefore(b, note));
    }
    toolbar.insertBefore(themeButton, note);
    // Editor settings (tiny_codelab/editorprefs): font size, line spacing and word wrap, kept for all editors of the site.
    settingsButton().then((settings) => toolbar.insertBefore(settings, themeButton)).catch(() => null);
    toolbar.insertBefore(fullscreenButton({root: viewer, editor, label: s.fullscreen, exitLabel: s.exitfullscreen}), note);
    if (block.run) {
        runButton.addEventListener('click', doRun);
        wireResetAndSave({block, editor, tabs, stdin, argsField, resetButton, store, time, note});
    }
    // Printed pages (worksheets): the code as plain text in place of the editor and its tools (tiny_codelab/print), with
    // the name over each file of an example with files.
    addPrintCopy(viewer, () => (tabs
        ? [{name: mainFileName(block.lang), text: getMain()},
            ...getFiles().map((file) => ({name: file.name, text: readableText(file)}))]
        : editor.getValue()));
    copyButton.addEventListener('click', async() => {
        try {
            await navigator.clipboard.writeText(editor.getValue());
            setIcon(copyButton, 'copied', s.copied);
            setTimeout(() => setIcon(copyButton, 'copy', s.copy), 1500);
        } catch (e) {
            // No clipboard access (insecure page or denied): the reader can still select the code.
        }
    });
};

/**
 * Build the viewer of a block once it comes near the screen.
 *
 * @param {IntersectionObserverEntry[]} entries
 */
const onVisible = (entries) => {
    entries.filter((e) => e.isIntersecting).forEach((e) => {
        observer.unobserve(e.target);
        const all = [...document.querySelectorAll(SELECTOR)];
        build(e.target, all.indexOf(e.target)).catch(() => {
            // The editor could not be loaded: show the code as it was.
            e.target.hidden = false;
            if (stdinOf(e.target)) {
                stdinOf(e.target).hidden = false;
            }
            if (argsOf(e.target)) {
                argsOf(e.target).hidden = false;
            }
            filesOf(e.target).forEach((f) => {
                f.element.hidden = false;
            });
        });
    });
};

/**
 * Find the blocks inside a part of the page.
 *
 * @param {Element|Document} root
 */
const prepare = (root) => {
    root.querySelectorAll(SELECTOR).forEach((pre) => {
        if (seen.has(pre) || pre.closest('.filter_codelab-viewer, [contenteditable="true"]')) {
            return;
        }
        seen.add(pre);
        observer.observe(pre);
    });
};

/**
 * Turn the CodeLab blocks of the page into editors.
 *
 * @param {Object} [settings] settings of the in-browser runtimes: {pyodide: address of Pyodide, or ''}
 * @param {?{contextid: number, share: boolean, view: boolean}} [classwork] the class view: the page's context, whether the
 *     user sends their copies (students) and whether they see the class (teachers)
 * @param {?{contextid: number, name: string, ai: boolean}} [tutorConfig] the tutor character of local_labtutor, null when
 *     it is off
 */
export const init = (settings, classwork = null, tutorConfig = null) => {
    if (initialised) {
        return;
    }
    initialised = true;
    config = Object.assign(config, settings || {});
    work = Object.assign(work, classwork || {});
    tutor = tutorConfig;
    observer = new IntersectionObserver(onVisible, {rootMargin: MARGIN});
    prepare(document);
    // Content added later (for example a forum post or a question in a modal) is filtered again.
    document.addEventListener(eventTypes.filterContentUpdated, (e) => {
        (e.detail.nodes || []).forEach((node) => node.querySelectorAll && prepare(node));
    });
};
