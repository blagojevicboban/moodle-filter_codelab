# Changelog

## 1.34.2 (2026-12-30)

- Lab tutor (local_labtutor 0.5.1): after a change in any file of the program the tutor asks for a new run instead of
  explaining the messages of the old one, and it learns whether the last run ended with an error.

## 1.34.1 (2026-12-30)

- A binary file of an example is printed as its bytes in hexadecimal digits. Needs tiny_codelab 1.62.0, which adds binary
  files to the examples.

## 1.34.0 (2026-12-30)

- Flowchart also for C examples: the code of the editor is drawn as a flowchart that runs step by step. Lines that have no
  exact counterpart in a flowchart (pointers, bit operators, structures) are listed above it. Needs tiny_algorithm 2.50.0;
  with an older one the button stays only on Python examples.

## 1.33.0 (2026-12-27)

- Complexity also for examples in C, C++, Java, JavaScript and every other language of the CodeLab runner but SQL: the run
  time against n, with the growth named. The input files, the arguments and the compiler of the example are used. Needs
  tiny_codelab 1.57.0 and the CodeLab runner 0.40.0; without them the button is only on Python examples, as before.
- Complexity of a Python example with several files measures the main program also while the tab of another file is open.

## 1.32.0 (2026-12-27)

- Ask for help: a student presses Ask for help on an example that runs; the last changes are sent to the teacher at once.
  The Class button of the teacher shows how many students ask, also while the panel is closed (looked up every 15
  seconds, once for the whole page). In the panel these students come first, who waits longest at the top, also when they
  have not changed the example yet. The teacher sends a short hint (up to 500 characters), which the student sees above
  the editor, or presses Done, which only lowers the hand. The student may lower the hand too.
- New capability filter/codelab:answerhelp (teachers; its permissions are copied from filter/codelab:viewclasswork). With
  separate groups a teacher sees and answers only the students of their own groups.
- Requests and answers nobody closed are deleted after 14 days; the privacy API exports and deletes them.
- Fixed: the label "not started" had too little contrast in some themes.

## 1.31.1 (2026-12-20)

- Faster pages on the whole site: the class panel and Follow the teacher are loaded on demand, no longer as part of the
  JavaScript that Moodle loads on every page.

## 1.31.0 (2026-12-14)

- Command line arguments: under the input of a runnable example a field Program arguments (one per line, from the
  teacher's block) that the reader can change. Run, Step and the program in the browser (Python) get them. Restore
  original puts the teacher's arguments back. Needs tiny_codelab 1.52 (and the CodeLab runner 0.34 for the arguments of
  C, C++, Java and C# on the runner).

## 1.30.0 (2026-12-13)

- The tutor character of local_labtutor (optional plugin, when the site has it and it is on for the page) appears next to
  each example that runs: hints from rules in three levels and, after an error of Python, Java or C#, the same explanation
  as under the console. With an AI provider it answers from the program and the console text, never with the solution.
  Examples with no typing help (noassist) get no tutor. The exercise text is data-codelab-task or the paragraph before
  the example.

## 1.29.0 (2026-12-13)

- CodeLens: links Run and Step above main (or the main block in Python) in every example that runs; they do what the
  buttons of the toolbar do.
- The editor of the examples gets the new tools of tiny_codelab 1.51: hints in the code, quick fixes, folding and a
  minimap for long programs.

## 1.28.1 (2026-12-02)

- Fixed: the Follow the teacher bar was shown on every example, with all its buttons, also when nobody was
  broadcasting (the Bootstrap d-flex class overrode the hidden attribute); it is shown only for a broadcast.

## 1.28.0 (2026-12-02)

- Follow the teacher: a teacher (new capability filter/codelab:broadcast) presses Broadcast live on an example; the code
  and the line of the debugger are sent at most once a second while they change, at once at each step. Students of the
  page see an offer to follow (never automatic): the editor then shows the teacher's code read-only with the step line,
  Take a copy keeps it as their own code, Stop following brings their code back. The teacher sees about how many
  students follow. Short web service calls and polling (every 5 seconds, 1.5 while following, longer after failures),
  no WebSockets; with separate groups only a teacher of the student's groups. A broadcast ends with the button, when
  the page is left, or two hours after its last change (cleanup task). The privacy API exports and deletes broadcasts.

## 1.27.0 (2026-12-01)

- Class view: Hide names shows the students as Student 1, Student 2 for the projector; a bar shows the share of each
  status and filters with a click; the new not started filter lists the students of the course without a copy.
- No error explanations in blocks without typing help (noassist).
- Printed pages show the code of each example as plain text.
- An error of a Web Lab page links to its tab and line.
- Editor settings button in the toolbar of each example.
- Requires tiny_codelab 1.42.0.

## 1.26.0 (2026-12-01)

- Relational algebra button on MySQL examples that run: an expression becomes SQL and runs on the tables of the
  example (requires tiny_codelab 1.41.0).

## 1.25.0 (2026-12-01)

- Plan and Transactions buttons on MySQL examples that run: the plan of the SELECT, and two sessions on one database
  for locks, COMMIT and ROLLBACK (requires tiny_codelab 1.39.0 and the CodeLab runner 0.29.0 for transactions).

## 1.24.0 (2026-12-01)

- Step by step button on MySQL examples that run: the SELECT of the code in the order the database works it out, with
  the table after each step (requires tiny_codelab 1.38.0).

## 1.23.0 (2026-12-01)

- MySQL examples: the SQL typing help knows the tables of the hidden setup, and MariaDB errors are explained under
  the console (requires tiny_codelab 1.37.0).

## 1.22.0 (2026-12-01)

- Tables / ER diagram switcher on MySQL examples: students can toggle between the tabular schema view and an interactive
  ER diagram (Crow's Foot and Chen notations) with live query JOIN highlighting, Schema Linter warnings, bidirectional
  SQL synchronization (with Undo/Redo) for student-created tables, locked setup table indicators, SVG/PNG export and
  sessionStorage layout persistence (requires tiny_codelab 1.36.0).

## 1.21.0 (2026-11-28)

- SQL Tables button on MySQL examples with a hidden CREATE TABLE setup: opens the schema and sample-rows panel beside
  or below the editor (requires tiny_codelab 1.35.0).
- Class view "Show changes" toggle: highlights added and removed lines compared to the teacher's starter example in
  both student cards and the full-screen projector view.

## 1.20.1 (2026-11-27)

- Flowchart panel hides the redundant generated-code pane (showCode: false) since the CodeLab editor already shows the
  Python code.
- Polished viewer toolbar and language pill badge, Dark mode styles for Class view and Flowchart (including Watch table,
  toggles and dark native scrollbars), and High Contrast Dark theme toggle fix.

## 1.20.0 (2026-11-26)

- Panels below or beside the code, as in VS Code (tiny_codelab 1.32): on a wide page the Step panel, the variables,
  Complexity, Flowchart, the input and the console of an example go beside the code by default; two icon buttons in
  the toolbar choose the place, and a bar between the columns changes their widths. Requires tiny_codelab 1.32.0.

## 1.19.0 (2026-11-25)

- The editor of a C or C++ example tells the language service of the CodeLab runner (tiny_codelab 1.28, runner 0.24)
  the language standard and the compiler profile of the example, so the typing help checks the code as it is compiled.

## 1.18.0 (2026-11-23)

- Interface translated into 14 more languages (29 total): Portuguese (Brazil), Turkish, Dutch, Russian, Ukrainian,
  Romanian, Hungarian, Bulgarian, Greek, Albanian, Japanese, Simplified Chinese, Korean and Arabic.
- Sandboxed HTML / CSS / JS live preview in the viewer: runs HTML examples with companion CSS and JS tabs directly in
  the browser without an execution server, hiding standard input.
- Added CSS card header badges for all 18 new languages (27 languages total).
- Requires tiny_codelab 1.24.0.

## 1.17.0 (2026-11-23)

- Multi-file examples: companion source, header and data files of an example appear as tabs above the editor, each
  with its own highlighting.
- Safe mode for C and C++: a toolbar button runs the example with AddressSanitizer and UndefinedBehaviorSanitizer on
  the CodeLab runner and marks the line of the error.
- The compiler profile and the language standard of an example go with interactive runs and runs for grading.
- Explanations of compiler errors and heap leak warnings come with tiny_codelab 1.23.0, which this version requires.

## 1.16.0 (2026-11-23)

- Files of an example for readers: examples with attached files (tiny_codelab 1.22.0) show them in a collapsible
  Files (n) section under the input where readers can view and edit them, Reset restores them, and runs in Python in
  the browser, on the CodeLab runner (0.10.0) and on Jobe receive them in the working folder.
- Requires tiny_codelab 1.22.0.

## 1.15.0 (2026-11-22)

- The interface in 12 more languages: German, French, Spanish, Italian, Portuguese, Polish, Croatian, Bosnian,
  Slovenian, Macedonian, Slovak and Czech (15 with English and Serbian). Needs tiny_codelab 1.21.0.

## 1.14.1 (2026-11-22)

- Accessibility: the console of an example is a region that can be scrolled with the keyboard; screen readers hear
  the end of a run with the start of its output instead of every line while it is written.
- Requires tiny_codelab 1.20.0.

## 1.14.0 (2026-11-22)

- Class view: buttons above the copies filter them by status (all, works, error, not run yet), each with its count.
- A daily scheduled task deletes copies whose activity or course no longer exists, and copies not changed for longer
  than the new setting Keep copies for (days, 365 by default, 0 keeps them).
- Class view in separate groups: the teacher's own students are chosen before the limit of 200 copies is applied.
- A shared copy has the same size limit as a run in tiny_codelab.

## 1.13.0 (2026-11-22)

- The same copy on every device: a student's changed copy of an example, which already went to the server for the
  class view, now also comes back on another computer or phone (web service filter_codelab_get_my_work). The newer
  of the copy in the browser and the copy on the server opens.
- Stable keys: examples with an id (class codelab-id-..., added by the dialog of tiny_codelab 1.18) keep their copies
  when other examples are added, removed or moved on the page. A copy saved before the example had an id moves to
  the id once, in the browser and from the server.
- Copies are deleted with their activity, course or user (event observers).
- Requires tiny_codelab 1.18.0.

## 1.12.0 (2026-11-22)

- AI explanations of errors: with tiny_codelab 1.17 (required) and the setting AI explanations of errors, a button under
  a compiler message or an error in the console asks the AI of the site to explain it.

## 1.11.2 (2026-11-21)

- The language files define pluginname too, besides filtername (Moodle Plugins review, #2).

## 1.11.1 (2026-11-20)

- Dark theme: the output panel below the editor is dark too, with light text and readable colours for the status,
  errors and an empty output (before, it stayed light grey and could show white text on it).
- No emoji in the block labels and the README.

## 1.11.0 (2026-11-12)

- Flowchart: with the algorithm plugins on the site (tiny_algorithm 2.13 or newer), Python examples get a Flowchart
  button that draws the code of the editor as a flowchart with the algorithm runner (Run, Step, Back, the variables,
  the trace table, the complexity chart and the code in other languages). Lines that are not drawn as blocks are
  named. The modules of the algorithm plugins are loaded only when the button is used. Needs tiny_codelab 1.11.0.

## 1.10.1 (2026-11-12)

- The status field of the class view table has no empty default, which the database layer refuses on a new install
  (1.10.0 failed to install cleanly in CI).

## 1.10.0 (2026-11-12)

- Class view, as in the algorithm plugins: a student's changed copy of an example and the result of its last run
  (runs, error) are kept on the server (table filter_codelab_work, web service filter_codelab_save_work); the original
  code removes the copy. Teachers get a Class button: cards of the students' copies with their name, result and code,
  refreshed every 20 seconds while open, Show large for the projector, and Open in my editor to run one.
- Capabilities filter/codelab:sharework (students) and filter/codelab:viewclasswork (teachers; in separate groups only
  their own groups unless they see all groups), web service filter_codelab_get_class_work, a Privacy API provider
  (export and delete of the copies), PHPUnit tests.

## 1.8.0 (2026-11-12)

- Complexity button for Python examples that run in the browser: lines run against n beside n, n log n and n², the
  growth named, a second version kept for comparison (tiny_codelab/complexity). Needs tiny_codelab 1.8.0.
- With tiny_codelab 1.6 and 1.7 the Step panel of the viewer also has Step back, the timeline and the memory view.

## 1.5.1 (2026-11-08)

- Toolbar in one row on phones: the language, Run, Step and Stop on the left; restore original, copy, theme and full
  screen as icon buttons on the right (their names are the titles).
- Input on phones with tiny_codelab 1.5.1: a check button and the Go key of the phone keyboard send the input line.
- Needs tiny_codelab 1.5.1.

## 1.5.0 (2026-11-08)

- Support for VS Code themes: reader theme toggle button (`🌓`) on the toolbar to switch between light and dark themes on any code example, saved in `localStorage`.
- Automatic detection of site dark mode (Moove, Boost, and system `prefers-color-scheme`).
- Dedicated dark mode container and toolbar styling matching the VS Code dark theme.
- Needs tiny_codelab 1.5.0.

## 1.4.0 (2026-11-07)

- Debugger of Step, as in the algorithm plugins, for Python in the browser and C and C++ on the CodeLab runner
  0.5.0: breakpoints (a click left of the line number; Run stops there), Step over, Step out, automatic steps with a
  speed, the call stack (a frame shows its variables) and a trace table of the values after each step. Needs tiny_codelab 1.4.0.

## 1.3.0 (2026-11-06)

- SQL examples (MySQL / MariaDB) on the CodeLab runner; their setup is never shown to readers.
- Full screen button. Needs tiny_codelab 1.3.0.

## 1.2.0 (2026-11-06)

- Step for C and C++ examples when the site has a CodeLab runner: line by line with the variables. Needs
  tiny_codelab 1.2.0.

## 1.1.0 (2026-11-06)

- Interactive programs in examples: with a CodeLab runner set in tiny_codelab, the reader types the input of C, C++,
  Java and C# programs while they run, and can stop them. Needs tiny_codelab 1.1.0.

## 1.0.0 (2026-11-06)

- First stable release. Needs tiny_codelab 1.0.0.

## 0.5.0 (2026-11-06)

- Python typing help from Jedi in the examples that readers can run. Needs tiny_codelab 0.5.0.

## 0.4.0 (2026-11-06)

- JavaScript (Node.js), Pascal and PHP examples. Needs tiny_codelab 0.4.0.

## 0.3.0 (2026-11-06)

- Python examples run in the reader's browser: `input()` in the console, Step with the line marked and the variables,
  Stop.

## 0.2.0 (2026-11-06)

- Code editors for the examples, built when they come near the screen: Run on Jobe, input field with the example's
  default input, Restore original, Copy, and the reader's own copy kept in the browser.

## 0.1.0 (2026-11-05)

- First skeleton of the plugin.
