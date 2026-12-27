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
 * Strings for component 'filter_codelab', language 'en'.
 *
 * @package    filter_codelab
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['classwork'] = 'Class';
$string['classworkall'] = 'All';
$string['classworkanon'] = 'Hide names';
$string['classworkclose'] = 'Close';
$string['classworkcount'] = 'Copies of the students: {$a}';
$string['classworkdiff'] = 'Show changes';
$string['classworkempty'] = 'No student has changed this example yet.';
$string['classworkerror'] = 'error';
$string['classworkfilter'] = 'Show copies';
$string['classworkfull'] = 'Show large';
$string['classworkhand'] = 'asks for help';
$string['classworkhanddone'] = 'Done';
$string['classworkhands'] = 'Asking for help: {$a}';
$string['classworkhint'] = 'Short hint for the student';
$string['classworkhintsend'] = 'Send';
$string['classworknone'] = 'No copy has this status.';
$string['classworknotrun'] = 'not run';
$string['classworknotstarted'] = 'not started';
$string['classworkok'] = 'runs';
$string['classworkrefresh'] = 'Refresh';
$string['classworkstudent'] = 'Student {$a}';
$string['classworkuse'] = 'Open in my editor';
$string['codelab:answerhelp'] = 'Answer students who ask for help with an example';
$string['codelab:broadcast'] = 'Broadcast an example live for the students to follow';
$string['codelab:sharework'] = 'Send one\'s own copy of an example to the teacher (class view)';
$string['codelab:viewclasswork'] = 'See the copies of an example the students changed (class view)';
$string['filtername'] = 'CodeLab';
$string['helpanswer'] = 'Answer from {$a}:';
$string['helpask'] = 'Ask for help';
$string['helpdismiss'] = 'Got it';
$string['helpdone'] = 'The teacher marked your request as done.';
$string['helplower'] = 'Lower hand';
$string['helpwaiting'] = 'You asked for help. The teacher sees your code; the answer will appear here.';
$string['keepdays'] = 'Keep copies for (days)';
$string['keepdays_desc'] = 'Copies of the examples that students saved for the class view are deleted when they have not changed for this many days (a scheduled task, once a day). 0 keeps them for good.';
$string['livebadge'] = 'Live';
$string['livebroadcast'] = 'Broadcast live';
$string['livebroadcaststop'] = 'Stop the broadcast';
$string['liveended'] = 'The broadcast ended.';
$string['livefollow'] = 'Follow the teacher';
$string['livefollowers'] = 'about {$a} following';
$string['livefollowing'] = 'Following {$a}: the editor shows the teacher\'s code and steps.';
$string['liveoffer'] = '{$a} is showing this example live.';
$string['livereconnecting'] = 'Reconnecting…';
$string['livestop'] = 'Stop following';
$string['livetakecopy'] = 'Take a copy';
$string['pluginname'] = 'CodeLab';
$string['privacy:metadata'] = 'The CodeLab filter keeps on the server only the copies for the class view (below); a student\'s edited copy also stays in the browser.';
$string['privacy:metadata:help'] = 'Students who ask for help with an example, and the teacher\'s short answer. Deleted when the student closes the answer, at the latest after 14 days without a change.';
$string['privacy:metadata:help:reply'] = 'The teacher\'s hint';
$string['privacy:metadata:help:timeraised'] = 'When the student asked';
$string['privacy:metadata:live'] = 'The teacher\'s code of an example while the teacher broadcasts it live (follow the teacher), removed when the broadcast ends or two hours later.';
$string['privacy:metadata:live:code'] = 'The teacher\'s code';
$string['privacy:metadata:live:contextid'] = 'The page with the example';
$string['privacy:metadata:live:timemodified'] = 'The last change';
$string['privacy:metadata:live:userid'] = 'The teacher';
$string['privacy:metadata:work'] = 'The last copy of an example each student changed, so the teacher can see the work of the class while it is done.';
$string['privacy:metadata:work:code'] = 'The student\'s program.';
$string['privacy:metadata:work:contextid'] = 'The page with the example.';
$string['privacy:metadata:work:status'] = 'Whether the last run of the copy ended well.';
$string['privacy:metadata:work:timemodified'] = 'When the copy was saved.';
$string['privacy:metadata:work:userid'] = 'The student.';
$string['privacy:path'] = 'CodeLab examples';
$string['privacy:pathhelp'] = 'Requests for help';
$string['privacy:pathlive'] = 'Live broadcasts';
$string['taskcleanupwork'] = 'Delete old copies of CodeLab examples';
