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

namespace filter_codelab\external;

use core_external\external_api;
use core_external\external_function_parameters;
use core_external\external_multiple_structure;
use core_external\external_single_structure;
use core_external\external_value;
use filter_codelab\local\students;

/**
 * The copies of an example the students changed, newest first, for the class view of the teacher, the students of the
 * course who have not started it (no copy) and those who ask for help. In a course with separate groups, a teacher who
 * cannot see all groups gets only the students of their own groups.
 *
 * @package    filter_codelab
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class get_class_work extends external_api {
    /** Most copies returned. */
    const MAX_COPIES = 200;

    /**
     * Parameters.
     *
     * @return external_function_parameters
     */
    public static function execute_parameters(): external_function_parameters {
        return new external_function_parameters([
            'contextid' => new external_value(PARAM_INT, 'Context of the page with the example'),
            'workkey' => new external_value(PARAM_ALPHANUMEXT, 'Which example of the page'),
        ]);
    }

    /**
     * The copies.
     *
     * @param int $contextid
     * @param string $workkey
     * @return array
     */
    public static function execute(int $contextid, string $workkey): array {
        global $DB;
        $params = self::validate_parameters(self::execute_parameters(), ['contextid' => $contextid, 'workkey' => $workkey]);
        $context = \context::instance_by_id($params['contextid']);
        self::validate_context($context);
        require_capability('filter/codelab:viewclasswork', $context);
        // Separate groups: only the students of the teacher's own groups, unless the teacher sees all groups.
        $coursecontext = $context->get_course_context(false);
        $allowed = students::allowed($context);
        if ($allowed === []) {
            return ['copies' => [], 'notstarted' => [], 'hands' => [], 'cananswer' => false];
        }
        // The students of the teacher's groups are chosen in the query, before the limit: otherwise the newest copies of
        // other groups could fill the limit and the teacher would see few or none of their own students.
        $select = 'contextid = :contextid AND workkey = :workkey';
        $sqlparams = ['contextid' => $context->id, 'workkey' => substr($params['workkey'], 0, 64)];
        if ($allowed !== null) {
            [$insql, $inparams] = $DB->get_in_or_equal(array_keys($allowed), SQL_PARAMS_NAMED, 'user');
            $select .= " AND userid {$insql}";
            $sqlparams += $inparams;
        }
        $records = $DB->get_records_select(
            'filter_codelab_work',
            $select,
            $sqlparams,
            'timemodified DESC',
            '*',
            0,
            self::MAX_COPIES
        );
        // Who asks for help is shown first, so their copies are there also when the newest copies fill the limit.
        $hands = help::raised($context, $allowed, $params['workkey']);
        $missing = array_diff(array_column($hands, 'userid'), array_column($records, 'userid'));
        if ($missing && count($records) >= self::MAX_COPIES) {
            [$insql, $inparams] = $DB->get_in_or_equal($missing, SQL_PARAMS_NAMED, 'hand');
            $records += $DB->get_records_select(
                'filter_codelab_work',
                "contextid = :contextid AND workkey = :workkey AND userid {$insql}",
                ['contextid' => $context->id, 'workkey' => substr($params['workkey'], 0, 64)] + $inparams
            );
        }
        $fields = \core_user\fields::for_name()->get_sql('', false, '', '', false)->selects;
        $users = $records ? $DB->get_records_list(
            'user',
            'id',
            array_unique(array_column($records, 'userid')),
            '',
            'id, deleted' . ($fields ? ", {$fields}" : '')
        ) : [];
        $out = [];
        foreach ($records as $r) {
            $user = $users[$r->userid] ?? null;
            if (!$user || $user->deleted || ($allowed !== null && empty($allowed[$r->userid]))) {
                continue;
            }
            $out[] = ['userid' => (int) $r->userid, 'fullname' => fullname($users[$r->userid]), 'code' => $r->code,
                'status' => (string) $r->status, 'timemodified' => (int) $r->timemodified];
        }
        return [
            'copies' => $out,
            'notstarted' => self::not_started($context, $coursecontext, $params['workkey'], $allowed),
            'hands' => array_values(array_map(fn($r) => ['userid' => (int) $r->userid, 'fullname' => fullname($r),
                'timeraised' => (int) $r->timeraised], $hands)),
            'cananswer' => has_capability('filter/codelab:answerhelp', $context),
        ];
    }

    /**
     * The active students of the course without a copy of the example: those who cannot see the class view, of the
     * teacher's groups with separate groups. Empty outside a course.
     *
     * @param \context $context context of the page
     * @param \context|false $coursecontext
     * @param string $workkey
     * @param array|null $allowed user ids of the teacher's groups (keys), or null for all
     * @return array of ['userid' => int, 'fullname' => string]
     */
    protected static function not_started(\context $context, $coursecontext, string $workkey, ?array $allowed): array {
        global $DB;
        if (!$coursecontext || $coursecontext->instanceid == SITEID) {
            return [];
        }
        $fields = \core_user\fields::for_name()->get_sql('u', false, '', '', false)->selects;
        $users = get_enrolled_users($coursecontext, '', 0, 'u.id' . ($fields ? ", {$fields}" : ''), null, 0, 0, true);
        $teachers = get_users_by_capability($context, 'filter/codelab:viewclasswork', 'u.id');
        $started = array_flip($DB->get_fieldset_select(
            'filter_codelab_work',
            'userid',
            'contextid = :contextid AND workkey = :workkey',
            ['contextid' => $context->id, 'workkey' => substr($workkey, 0, 64)]
        ));
        $out = [];
        foreach ($users as $user) {
            if (
                isset($teachers[$user->id]) || isset($started[$user->id])
                    || ($allowed !== null && empty($allowed[$user->id]))
            ) {
                continue;
            }
            $out[] = ['userid' => (int) $user->id, 'fullname' => fullname($user)];
            if (count($out) >= self::MAX_COPIES) {
                break;
            }
        }
        return $out;
    }

    /**
     * What is returned.
     *
     * @return external_single_structure
     */
    public static function execute_returns(): external_single_structure {
        return new external_single_structure([
            'copies' => new external_multiple_structure(new external_single_structure([
                'userid' => new external_value(PARAM_INT, 'The student'),
                'fullname' => new external_value(PARAM_TEXT, 'Name of the student'),
                'code' => new external_value(PARAM_RAW, 'The program'),
                'status' => new external_value(PARAM_ALPHA, 'Result of the last run: ok, error, or empty'),
                'timemodified' => new external_value(PARAM_INT, 'When it was saved'),
            ])),
            'notstarted' => new external_multiple_structure(new external_single_structure([
                'userid' => new external_value(PARAM_INT, 'The student'),
                'fullname' => new external_value(PARAM_TEXT, 'Name of the student'),
            ]), 'Students of the course without a copy'),
            'hands' => new external_multiple_structure(new external_single_structure([
                'userid' => new external_value(PARAM_INT, 'The student'),
                'fullname' => new external_value(PARAM_TEXT, 'Name of the student'),
                'timeraised' => new external_value(PARAM_INT, 'Since when the student asks for help'),
            ]), 'Students who ask for help, who waits longest first'),
            'cananswer' => new external_value(PARAM_BOOL, 'The teacher may answer them'),
        ]);
    }
}
