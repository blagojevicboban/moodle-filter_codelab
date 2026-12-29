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
 * CodeLab filter.
 *
 * @package    filter_codelab
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

namespace filter_codelab;

use tiny_codelab\local\runtime;

/**
 * Turns CodeLab blocks (pre elements with the codelab class) into code editors that readers can run.
 *
 * @package    filter_codelab
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class text_filter extends \core_filters\text_filter {
    /** Version of tiny_algorithm whose C to flowchart keeps the meaning of the code (2.50.0). */
    const ALGORITHM_C_VERSION = 2026123000;

    /**
     * Load the viewer module when the text contains a CodeLab block; the text itself is left unchanged.
     *
     * @param string $text
     * @param array $options
     * @return string
     */
    public function filter($text, array $options = []) {
        global $PAGE;
        // The settings are classes (codelab-lang-c, codelab-run), which Moodle's HTML cleaning keeps.
        if (!is_string($text) || !preg_match('/<pre[^>]*\bclass="[^"]*\bcodelab\b/', $text)) {
            return $text;
        }
        // The class view: students send their changed copies of the examples, teachers see the copies of the class.
        $context = $PAGE->context;
        $work = ['contextid' => $context->id, 'share' => false, 'view' => false];
        if (isloggedin() && !isguestuser() && $context->get_course_context(false)) {
            $work['share'] = has_capability('filter/codelab:sharework', $context);
            $work['view'] = has_capability('filter/codelab:viewclasswork', $context);
            // Follow the teacher: the teacher broadcasts, everyone else who is logged in may follow.
            $work['broadcast'] = has_capability('filter/codelab:broadcast', $context);
            $work['follow'] = !$work['broadcast'];
        }
        // The tutor character (local_labtutor, optional): null when the plugin is missing or off on this page.
        $tutor = class_exists('\\local_labtutor\\local\\tutor') ? \local_labtutor\local\tutor::config($context) : null;
        $PAGE->requires->js_call_amd('filter_codelab/viewer', 'init', [
            runtime::config() + ['flowchartc' => self::flowchart_c()],
            $work,
            $tutor,
        ]);
        return $text;
    }

    /**
     * Whether the algorithm plugins can draw a C example as a flowchart. The older ones read C too, but without its
     * whole-number division, cases without break and other things that change the result.
     *
     * @return bool
     */
    public static function flowchart_c(): bool {
        return (int) get_config('tiny_algorithm', 'version') >= self::ALGORITHM_C_VERSION;
    }
}
