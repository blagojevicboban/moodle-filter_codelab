# CodeLab filter (filter_codelab)

**Website:** [CodeLab on CodeLab Edu](https://codelabedu.com/) · [playground](https://play.codelabedu.com) · [free question packs](https://codelabedu.com/packs)

[![Moodle Plugin CI](https://github.com/blagojevicboban/moodle-filter_codelab/actions/workflows/ci.yml/badge.svg)](https://github.com/blagojevicboban/moodle-filter_codelab/actions/workflows/ci.yml)
[![Moodle](https://img.shields.io/badge/Moodle-4.5%20to%205.3-orange.svg)](https://moodle.org)
[![PHP](https://img.shields.io/badge/PHP-8.2%2B-purple.svg)](https://php.net)
[![License](https://img.shields.io/badge/License-GPL%20v3-blue.svg)](LICENSE)

This filter turns **CodeLab** program examples in Moodle texts into code editors that readers can edit and run.
The examples are inserted with [tiny_codelab](https://github.com/blagojevicboban/moodle-tiny_codelab). The editor is the
code editor of VS Code ([Monaco](https://microsoft.github.io/monaco-editor/)).

Languages (**26 programming languages plus HTML / CSS / JS**): **C**, **C++**, **Python**, **Java**, **C#**, **JavaScript** (Node.js), **Pascal**, **PHP**,
**MySQL (MariaDB)**, **HTML / CSS / JS** (sandboxed live preview in the browser), plus **TypeScript**, **Bash**, **Go**,
**Rust**, **R**, **Ruby**, **Lua**, **Kotlin**, **Perl**, **Octave**, **Julia**, **Scheme**, **Dart**, **Scala**,
**Elixir**, **Swift** and **Haskell** on the CodeLab runner.

> Status: **stable**.

> **Live demo:** [demo.codelabedu.com](https://demo.codelabedu.com) (look around as a guest, or use `teacher` / `student` with password `Demo-2026`; reset every night)

> **Video:** [CodeLab for Moodle — Live Coding, Debugger, Memory View & Auto-Grading](https://youtu.be/gtgCy4W-2Dc)

![CodeLab for Moodle interactive demo](docs/screenshots/hero.gif)

## Screenshots

| Trees in Memory View | Weighted Graphs (Dijkstra) |
|---|---|
| ![Binary tree in memory view](docs/screenshots/binary-tree.png) | ![Graph Dijkstra in memory view](docs/screenshots/graph-dijkstra.png) |

| Browser matplotlib Charts | Class View (Projector Mode) |
|---|---|
| ![matplotlib in the browser](docs/screenshots/matplotlib-chart.png) | ![Class view projector mode](docs/screenshots/class-view-projector.png) |

| JavaScript with csv-parse and Files | NPM Packages (lodash & dayjs) |
|---|---|
| ![JavaScript with csv-parse and CSV files](docs/screenshots/js-npm-csv.png) | ![JavaScript with lodash and dayjs](docs/screenshots/js-npm-packages.png) |

![Multi-file Node.js modules](docs/screenshots/js-multifile-modules.png)

![Follow the teacher live broadcast](docs/screenshots/follow-the-teacher.png)

> **Important:** after installing, switch the filter on in *Site administration → Plugins → Filters → Manage filters*
> (**CodeLab → On**). Until then, readers see the examples as plain code: they cannot edit or run them.

## Features

- **Panels below or beside the code** (tiny_codelab 1.32): on a wide page Step, the variables, the input and the console
  go to the right of the code; two icon buttons in the toolbar put them below or beside it, as in VS Code.
- **Theme Toggle**: Readers can switch between light and dark VS Code themes directly on the block.
- **Run**: the program is compiled and run on the [Jobe](https://github.com/trampgeek/jobe) server of tiny_codelab.
  The output appears under the editor. An input field holds the input of the program, prefilled with the example's
  default input.
- **Python in the browser** ([Pyodide](https://pyodide.org)):
  - `input()` asks in the console while the program runs;
  - **Step** marks the line that runs next and shows the variables, with changed values highlighted;
  - **Stop** also ends an endless loop;
  - typing help from Jedi: methods of the reader's own variables, parameters of calls and syntax errors.
- **Restore original** and **Copy**.
- **The reader's own copy**: the reader's changes are kept in their browser, so they are still there after a reload.
- **Fast pages**: an editor is built only when its example comes near the screen. Pages with dozens of examples stay quick.
- Examples without `codelab-run` are shown read-only, with syntax highlighting.
- **Class view**: a student's changed copy of an example and the result of its last run go to the server; a teacher
  clicks **Class** and sees the copies of the students as cards (name, *runs* / *error* / *not run*, the code),
  refreshed every 20 seconds, with **Show large** for the projector and **Open in my editor** to run one. Capabilities
  `filter/codelab:sharework` (students) and `filter/codelab:viewclasswork` (teachers); in separate groups a teacher
  sees only their own groups. Buttons above the cards filter the copies by status, each with its count (1.14).
- **Ask for help** (1.32): a student presses **Ask for help** on an example; the teacher sees the number of raised hands on
  the **Class** button (also while the panel is closed) and these students first in the panel, who waits longest at the
  top. The teacher sends a short hint, shown above the student's editor, or presses **Done** after helping in person. The
  student needs `filter/codelab:sharework`, the teacher `filter/codelab:viewclasswork` and `filter/codelab:answerhelp`.
- **The same copy on every device** (1.13): a student who changed an example finds the changed copy on another
  computer or phone too; the newer of the copy in the browser and the copy on the server opens. Examples inserted or
  saved with tiny_codelab 1.18 have an id (class `codelab-id-...`), so copies stay with their example when examples are
  added, removed or moved on the page; older copies move to the id once. Copies go away with their activity, course
  or user.
- **Complexity**: for Python in the browser the lines run against n beside n, n log n and n²; for the other languages the
  run time measured by the CodeLab runner (0.40.0 or newer, tiny_codelab 1.57). A kept version is drawn for comparison.
- **Flowchart** (Python, when the site has the algorithm plugins, tiny_algorithm 2.13 or newer): the code of the editor
  drawn as a flowchart that runs step by step, with its variables, trace table and the code in other languages.

## Manual

The [CodeLab manual](https://github.com/blagojevicboban/moodle-tiny_codelab/blob/main/docs/MANUAL.md) covers the three plugins for teachers, students and administrators.

## Installation

1. Install **tiny_codelab** first, then **filter_codelab** and **qtype_codelab**.
2. In the settings of tiny_codelab, set the address and the API key of your Jobe server.
3. **Important: switch the filter on.** Go to *Site administration → Plugins → Filters → Manage filters* and set
   **CodeLab** to **On**. Until the filter is on, readers see the examples as plain code: they cannot edit or run them.

## Requirements

- Moodle 4.5 to 5.3
- PHP 8.2+
- [tiny_codelab](https://github.com/blagojevicboban/moodle-tiny_codelab) 1.32.0 or newer, installed first

## The CodeLab plugins

| Plugin | What it does |
|---|---|
| [tiny_codelab](https://github.com/blagojevicboban/moodle-tiny_codelab) | Inserts examples in the TinyMCE editor; the core of the others |
| **filter_codelab** (this plugin) | Turns examples into code editors that readers can edit and run |
| [qtype_codelab](https://github.com/blagojevicboban/moodle-qtype_codelab) | Programming question: the student's program is graded on the teacher's tests |

## Privacy

For the class view the filter keeps the last changed copy of an example of each student, with the result of its last
run and the time (table `filter_codelab_work`); the original code removes it. The Privacy API exports and deletes these
copies, and they are deleted with their activity, course or user. A daily scheduled task (1.14) also deletes copies
left from a removed activity, and copies not changed for longer than the setting **Keep copies for** (365 days by
default, 0 keeps them). The student gets their own copies back on another
device (web service `filter_codelab_get_my_work`). The reader's copy of an example also stays in their browser
(localStorage).
Programs are run on the Jobe server of tiny_codelab. Python runs in the reader's browser; see the tiny_codelab README.

## Support the project

This plugin is free and open source, and every feature in it stays free. If it is useful in your teaching, you can support its development:

- [Sponsor on GitHub](https://github.com/sponsors/blagojevicboban)
- [Donate via PayPal](https://paypal.me/blagojevicboban)

A donation is voluntary. It does not unlock features or buy support. Bug reports and ideas are just as welcome in the issue tracker of this repository.

## License

GNU GPL v3 or later. © 2026 Boban Blagojević
