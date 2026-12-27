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

namespace filter_codelab\privacy;

use core_privacy\local\metadata\collection;
use core_privacy\local\request\approved_contextlist;
use core_privacy\local\request\approved_userlist;
use core_privacy\local\request\contextlist;
use core_privacy\local\request\transform;
use core_privacy\local\request\userlist;
use core_privacy\local\request\writer;

/**
 * Privacy provider: the copies of examples the students changed, kept for the class view of the teacher, the teacher's
 * broadcasts, and the students' requests for help with the teachers' answers.
 *
 * @package    filter_codelab
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class provider implements
    \core_privacy\local\metadata\provider,
    \core_privacy\local\request\core_userlist_provider,
    \core_privacy\local\request\plugin\provider {
    /** The tables with data of users: the copies of the class view, the broadcasts and the requests for help. */
    const TABLES = ['filter_codelab_work', 'filter_codelab_live', 'filter_codelab_help'];

    /**
     * The data kept.
     *
     * @param collection $collection
     * @return collection
     */
    public static function get_metadata(collection $collection): collection {
        $collection->add_database_table('filter_codelab_work', [
            'contextid' => 'privacy:metadata:work:contextid',
            'userid' => 'privacy:metadata:work:userid',
            'code' => 'privacy:metadata:work:code',
            'status' => 'privacy:metadata:work:status',
            'timemodified' => 'privacy:metadata:work:timemodified',
        ], 'privacy:metadata:work');
        $collection->add_database_table('filter_codelab_live', [
            'contextid' => 'privacy:metadata:live:contextid',
            'userid' => 'privacy:metadata:live:userid',
            'code' => 'privacy:metadata:live:code',
            'timemodified' => 'privacy:metadata:live:timemodified',
        ], 'privacy:metadata:live');
        $collection->add_database_table('filter_codelab_help', [
            'contextid' => 'privacy:metadata:work:contextid',
            'userid' => 'privacy:metadata:work:userid',
            'reply' => 'privacy:metadata:help:reply',
            'replyby' => 'privacy:metadata:live:userid',
            'timeraised' => 'privacy:metadata:help:timeraised',
            'timemodified' => 'privacy:metadata:live:timemodified',
        ], 'privacy:metadata:help');
        return $collection;
    }

    /**
     * Contexts with copies of a user.
     *
     * @param int $userid
     * @return contextlist
     */
    public static function get_contexts_for_userid(int $userid): contextlist {
        $contextlist = new contextlist();
        foreach (self::TABLES as $table) {
            $contextlist->add_from_sql("SELECT DISTINCT contextid FROM {{$table}} WHERE userid = :userid", ['userid' => $userid]);
        }
        // A teacher who answered.
        $contextlist->add_from_sql(
            'SELECT DISTINCT contextid FROM {filter_codelab_help} WHERE replyby = :userid',
            ['userid' => $userid]
        );
        return $contextlist;
    }

    /**
     * Users with copies in a context.
     *
     * @param userlist $userlist
     */
    public static function get_users_in_context(userlist $userlist) {
        foreach (self::TABLES as $table) {
            $userlist->add_from_sql(
                'userid',
                "SELECT userid FROM {{$table}} WHERE contextid = :contextid",
                ['contextid' => $userlist->get_context()->id]
            );
        }
        $userlist->add_from_sql(
            'replyby',
            'SELECT replyby FROM {filter_codelab_help} WHERE contextid = :contextid AND replyby <> 0',
            ['contextid' => $userlist->get_context()->id]
        );
    }

    /**
     * Export the copies of a user.
     *
     * @param approved_contextlist $contextlist
     */
    public static function export_user_data(approved_contextlist $contextlist) {
        global $DB;
        $userid = $contextlist->get_user()->id;
        foreach ($contextlist->get_contexts() as $context) {
            $records = $DB->get_records(
                'filter_codelab_work',
                ['contextid' => $context->id, 'userid' => $userid],
                'timemodified ASC'
            );
            if (!$records) {
                continue;
            }
            $copies = array_map(fn($r) => (object) [
                'example' => $r->workkey,
                'code' => $r->code,
                'status' => $r->status,
                'timemodified' => transform::datetime($r->timemodified),
            ], array_values($records));
            writer::with_context($context)->export_data(
                [get_string('privacy:path', 'filter_codelab')],
                (object) ['copies' => $copies]
            );
        }
        // The teacher's broadcasts (follow the teacher).
        foreach ($contextlist->get_contexts() as $context) {
            $records = $DB->get_records('filter_codelab_live', ['contextid' => $context->id, 'userid' => $userid]);
            if ($records) {
                writer::with_context($context)->export_data(
                    [get_string('privacy:pathlive', 'filter_codelab')],
                    (object) ['broadcasts' => array_map(
                        fn($r) => (object) ['example' => $r->workkey, 'code' => $r->code,
                        'timemodified' => transform::datetime($r->timemodified)],
                        array_values($records)
                    )]
                );
            }
        }
        // Requests for help of a student, and the answers a teacher gave (without the student's name).
        foreach ($contextlist->get_contexts() as $context) {
            $records = $DB->get_records_select(
                'filter_codelab_help',
                'contextid = :contextid AND (userid = :userid OR replyby = :replyby)',
                ['contextid' => $context->id, 'userid' => $userid, 'replyby' => $userid],
                'timemodified ASC'
            );
            if ($records) {
                writer::with_context($context)->export_data(
                    [get_string('privacy:pathhelp', 'filter_codelab')],
                    (object) ['requests' => array_map(
                        fn($r) => (object) ['example' => $r->workkey, 'reply' => (string) $r->reply,
                        'own' => transform::yesno((int) $r->userid === (int) $userid),
                        'timeraised' => transform::datetime($r->timeraised),
                        'timemodified' => transform::datetime($r->timemodified)],
                        array_values($records)
                    )]
                );
            }
        }
    }

    /**
     * Delete all copies in a context.
     *
     * @param \context $context
     */
    public static function delete_data_for_all_users_in_context(\context $context) {
        global $DB;
        foreach (self::TABLES as $table) {
            $DB->delete_records($table, ['contextid' => $context->id]);
        }
    }

    /**
     * Delete the copies of a user in some contexts.
     *
     * @param approved_contextlist $contextlist
     */
    public static function delete_data_for_user(approved_contextlist $contextlist) {
        global $DB;
        $userid = $contextlist->get_user()->id;
        foreach ($contextlist->get_contexts() as $context) {
            foreach (self::TABLES as $table) {
                $DB->delete_records($table, ['contextid' => $context->id, 'userid' => $userid]);
            }
            // The answers a teacher gave belong to the students: only the teacher's id goes.
            $DB->set_field('filter_codelab_help', 'replyby', 0, ['contextid' => $context->id, 'replyby' => $userid]);
        }
    }

    /**
     * Delete the copies of some users in a context.
     *
     * @param approved_userlist $userlist
     */
    public static function delete_data_for_users(approved_userlist $userlist) {
        global $DB;
        $userids = $userlist->get_userids();
        if (!$userids) {
            return;
        }
        [$insql, $params] = $DB->get_in_or_equal($userids, SQL_PARAMS_NAMED);
        $params['contextid'] = $userlist->get_context()->id;
        foreach (self::TABLES as $table) {
            $DB->delete_records_select($table, "contextid = :contextid AND userid {$insql}", $params);
        }
        $DB->set_field_select('filter_codelab_help', 'replyby', 0, "contextid = :contextid AND replyby {$insql}", $params);
    }
}
