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
 * Ask for help: a student raises a hand on an example (ask) and looks for the answer (state); the teacher sees how many
 * hands are up on the examples of the page (hands) and answers with a short hint or just lowers the hand (reply). One
 * row per example and student, removed when the student has read the answer or lowers the hand, or by the cleanup task.
 *
 * @package    filter_codelab
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class help extends external_api {
    /** Longest hint, in characters. */
    const MAX_HINT = 500;

    /** Days a request or an answer nobody read is kept. */
    const KEEPDAYS = 14;

    /**
     * Parameters of ask.
     *
     * @return external_function_parameters
     */
    public static function ask_parameters(): external_function_parameters {
        return new external_function_parameters([
            'contextid' => new external_value(PARAM_INT, 'Context of the page with the example'),
            'workkey' => new external_value(PARAM_ALPHANUMEXT, 'Which example of the page'),
            'raised' => new external_value(PARAM_BOOL, 'True to ask for help, false to lower the hand or close the answer'),
        ]);
    }

    /**
     * Raise or lower the student's hand. A new request removes the last answer.
     *
     * @param int $contextid
     * @param string $workkey
     * @param bool $raised
     * @return array
     */
    public static function ask(int $contextid, string $workkey, bool $raised): array {
        global $DB, $USER;
        $params = self::validate_parameters(self::ask_parameters(), compact('contextid', 'workkey', 'raised'));
        $context = \context::instance_by_id($params['contextid']);
        self::validate_context($context);
        require_capability('filter/codelab:sharework', $context);
        $where = ['contextid' => $context->id, 'workkey' => substr($params['workkey'], 0, 64), 'userid' => $USER->id];
        if (!$params['raised']) {
            $DB->delete_records('filter_codelab_help', $where);
            return self::describe(null);
        }
        $record = $DB->get_record('filter_codelab_help', $where);
        // A second click (or a second tab) keeps the place in the queue.
        if (!$record || !$record->raised) {
            $fields = ['raised' => 1, 'reply' => '', 'replyby' => 0, 'timeraised' => time(), 'timemodified' => time()];
            if ($record) {
                $DB->update_record('filter_codelab_help', (object) (['id' => $record->id] + $fields));
            } else {
                $DB->insert_record('filter_codelab_help', (object) ($where + $fields));
            }
        }
        return self::describe($DB->get_record('filter_codelab_help', $where));
    }

    /**
     * What ask returns.
     *
     * @return external_single_structure
     */
    public static function ask_returns(): external_single_structure {
        return new external_single_structure(self::state_fields());
    }

    /**
     * Parameters of state.
     *
     * @return external_function_parameters
     */
    public static function state_parameters(): external_function_parameters {
        return new external_function_parameters([
            'contextid' => new external_value(PARAM_INT, 'Context of the page with the example'),
            'workkey' => new external_value(PARAM_ALPHANUMEXT, 'Which example of the page'),
        ]);
    }

    /**
     * The student's own request and its answer.
     *
     * @param int $contextid
     * @param string $workkey
     * @return array
     */
    public static function state(int $contextid, string $workkey): array {
        global $DB, $USER;
        $params = self::validate_parameters(self::state_parameters(), compact('contextid', 'workkey'));
        $context = \context::instance_by_id($params['contextid']);
        self::validate_context($context);
        require_capability('filter/codelab:sharework', $context);
        return self::describe($DB->get_record('filter_codelab_help', ['contextid' => $context->id,
            'workkey' => substr($params['workkey'], 0, 64), 'userid' => $USER->id]) ?: null);
    }

    /**
     * What state returns.
     *
     * @return external_single_structure
     */
    public static function state_returns(): external_single_structure {
        return new external_single_structure(self::state_fields());
    }

    /**
     * Parameters of reply.
     *
     * @return external_function_parameters
     */
    public static function reply_parameters(): external_function_parameters {
        return new external_function_parameters([
            'contextid' => new external_value(PARAM_INT, 'Context of the page with the example'),
            'workkey' => new external_value(PARAM_ALPHANUMEXT, 'Which example of the page'),
            'userid' => new external_value(PARAM_INT, 'The student'),
            // Raw, because a hint may be code (i<n); it is only ever shown as text.
            'hint' => new external_value(PARAM_RAW, 'A short hint, empty to only lower the hand', VALUE_DEFAULT, ''),
        ]);
    }

    /**
     * Answer a student who asks for help; the hand goes down.
     *
     * @param int $contextid
     * @param string $workkey
     * @param int $userid
     * @param string $hint
     * @return array
     */
    public static function reply(int $contextid, string $workkey, int $userid, string $hint = ''): array {
        global $DB, $USER;
        $params = self::validate_parameters(self::reply_parameters(), compact('contextid', 'workkey', 'userid', 'hint'));
        $context = \context::instance_by_id($params['contextid']);
        self::validate_context($context);
        require_capability('filter/codelab:viewclasswork', $context);
        require_capability('filter/codelab:answerhelp', $context);
        $hint = trim($params['hint']);
        if (\core_text::strlen($hint) > self::MAX_HINT) {
            throw new \invalid_parameter_exception('The hint is too long');
        }
        $allowed = students::allowed($context);
        if ($allowed !== null && empty($allowed[$params['userid']])) {
            throw new \invalid_parameter_exception('The student is not in your groups');
        }
        $record = $DB->get_record('filter_codelab_help', ['contextid' => $context->id,
            'workkey' => substr($params['workkey'], 0, 64), 'userid' => $params['userid'], 'raised' => 1]);
        // The student lowered the hand meanwhile, or another teacher answered.
        if (!$record) {
            return ['answered' => false];
        }
        $DB->update_record('filter_codelab_help', (object) ['id' => $record->id, 'raised' => 0, 'reply' => $hint,
            'replyby' => $USER->id, 'timemodified' => time()]);
        return ['answered' => true];
    }

    /**
     * What reply returns.
     *
     * @return external_single_structure
     */
    public static function reply_returns(): external_single_structure {
        return new external_single_structure([
            'answered' => new external_value(PARAM_BOOL, 'False when the student no longer asked for help'),
        ]);
    }

    /**
     * Parameters of hands.
     *
     * @return external_function_parameters
     */
    public static function hands_parameters(): external_function_parameters {
        return new external_function_parameters([
            'contextid' => new external_value(PARAM_INT, 'Context of the page with the examples'),
        ]);
    }

    /**
     * How many students ask for help on each example of a page (only those with somebody asking).
     *
     * @param int $contextid
     * @return array
     */
    public static function hands(int $contextid): array {
        $params = self::validate_parameters(self::hands_parameters(), ['contextid' => $contextid]);
        $context = \context::instance_by_id($params['contextid']);
        self::validate_context($context);
        require_capability('filter/codelab:viewclasswork', $context);
        $counts = [];
        foreach (self::raised($context, students::allowed($context)) as $record) {
            $counts[$record->workkey] = ($counts[$record->workkey] ?? 0) + 1;
        }
        $out = [];
        foreach ($counts as $workkey => $count) {
            $out[] = ['workkey' => (string) $workkey, 'count' => $count];
        }
        return ['hands' => $out];
    }

    /**
     * What hands returns.
     *
     * @return external_single_structure
     */
    public static function hands_returns(): external_single_structure {
        return new external_single_structure([
            'hands' => new external_multiple_structure(new external_single_structure([
                'workkey' => new external_value(PARAM_ALPHANUMEXT, 'Which example of the page'),
                'count' => new external_value(PARAM_INT, 'How many students ask for help'),
            ])),
        ]);
    }

    /**
     * The raised hands of a page or of one example, who waits longest first.
     *
     * @param \context $context
     * @param array|null $allowed user ids of the teacher's groups (keys), or null for all
     * @param string|null $workkey
     * @return array of records with id, workkey, userid, timeraised and the name fields of the user
     */
    public static function raised(\context $context, ?array $allowed, ?string $workkey = null): array {
        global $DB;
        $fields = \core_user\fields::for_name()->get_sql('u')->selects;
        $sql = "SELECT h.id, h.workkey, h.userid, h.timeraised {$fields}
                  FROM {filter_codelab_help} h
                  JOIN {user} u ON u.id = h.userid AND u.deleted = 0
                 WHERE h.contextid = :contextid AND h.raised = 1";
        $params = ['contextid' => $context->id];
        if ($workkey !== null) {
            $sql .= ' AND h.workkey = :workkey';
            $params['workkey'] = substr($workkey, 0, 64);
        }
        $records = $DB->get_records_sql($sql . ' ORDER BY h.timeraised, h.id', $params);
        return $allowed === null ? $records : array_filter($records, fn($r) => !empty($allowed[$r->userid]));
    }

    /**
     * A request as the student sees it.
     *
     * @param \stdClass|null $record
     * @return array
     */
    public static function describe(?\stdClass $record): array {
        if (!$record) {
            return ['raised' => false, 'answered' => false, 'hint' => '', 'teacher' => ''];
        }
        $teacher = $record->replyby ? \core_user::get_user($record->replyby) : null;
        return ['raised' => (bool) $record->raised, 'answered' => !$record->raised, 'hint' => (string) $record->reply,
            'teacher' => $teacher && !$teacher->deleted ? fullname($teacher) : ''];
    }

    /**
     * The fields of describe.
     *
     * @return array
     */
    public static function state_fields(): array {
        return [
            'raised' => new external_value(PARAM_BOOL, 'The student asks for help'),
            'answered' => new external_value(PARAM_BOOL, 'A teacher answered or lowered the hand'),
            'hint' => new external_value(PARAM_RAW, 'The hint as plain text, empty when the hand was only lowered'),
            'teacher' => new external_value(PARAM_TEXT, 'Name of the teacher who answered'),
        ];
    }
}
