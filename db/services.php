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
 * Web services of the CodeLab filter: the class view.
 *
 * @package    filter_codelab
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$functions = [
    'filter_codelab_save_work' => [
        'classname' => \filter_codelab\external\save_work::class,
        'description' => 'Keep the student\'s copy of an example for the class view of the teacher.',
        'type' => 'write',
        'ajax' => true,
        'capabilities' => 'filter/codelab:sharework',
    ],
    'filter_codelab_get_my_work' => [
        'classname' => \filter_codelab\external\get_my_work::class,
        'description' => 'The reader\'s own changed copies of the examples of a page (on another computer too).',
        'type' => 'read',
        'ajax' => true,
        'capabilities' => 'filter/codelab:sharework',
    ],
    'filter_codelab_get_class_work' => [
        'classname' => \filter_codelab\external\get_class_work::class,
        'description' => 'The copies of an example the students changed (class view).',
        'type' => 'read',
        'ajax' => true,
        'capabilities' => 'filter/codelab:viewclasswork',
    ],
    'filter_codelab_live_publish' => [
        'classname' => \filter_codelab\external\live::class,
        'methodname' => 'publish',
        'description' => 'Follow the teacher: keep the teacher\'s code of an example for the followers, or end the broadcast.',
        'type' => 'write',
        'ajax' => true,
        'capabilities' => 'filter/codelab:broadcast',
    ],
    'filter_codelab_live_get' => [
        'classname' => \filter_codelab\external\live::class,
        'methodname' => 'get',
        'description' => 'Follow the teacher: the newest broadcast of an example.',
        'type' => 'read',
        'ajax' => true,
    ],
    'filter_codelab_help_ask' => [
        'classname' => \filter_codelab\external\help::class,
        'methodname' => 'ask',
        'description' => 'Raise or lower the hand of the student on an example.',
        'type' => 'write',
        'ajax' => true,
        'capabilities' => 'filter/codelab:sharework',
    ],
    'filter_codelab_help_state' => [
        'classname' => \filter_codelab\external\help::class,
        'methodname' => 'state',
        'description' => 'The own request for help and its answer.',
        'type' => 'read',
        'ajax' => true,
        'capabilities' => 'filter/codelab:sharework',
    ],
    'filter_codelab_help_reply' => [
        'classname' => \filter_codelab\external\help::class,
        'methodname' => 'reply',
        'description' => 'Answer a student who asks for help.',
        'type' => 'write',
        'ajax' => true,
        'capabilities' => 'filter/codelab:viewclasswork, filter/codelab:answerhelp',
    ],
    'filter_codelab_help_hands' => [
        'classname' => \filter_codelab\external\help::class,
        'methodname' => 'hands',
        'description' => 'How many students ask for help on the examples of a page.',
        'type' => 'read',
        'ajax' => true,
        'capabilities' => 'filter/codelab:viewclasswork',
    ],
];
