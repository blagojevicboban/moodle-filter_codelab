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

namespace filter_codelab;

use core_external\external_api;
use core_privacy\local\request\approved_contextlist;
use core_privacy\local\request\approved_userlist;
use core_privacy\local\request\userlist;
use core_privacy\local\request\writer;
use filter_codelab\external\get_class_work;
use filter_codelab\external\get_my_work;
use filter_codelab\external\help;
use filter_codelab\external\save_work;
use filter_codelab\privacy\provider;

/**
 * Unit tests of the requests for help: a student asks, the teacher (of the student's group) sees and answers, the
 * student reads and closes the answer; the capabilities, the cleanup and the privacy API.
 *
 * @package    filter_codelab
 * @category   test
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 * @covers     \filter_codelab\external\help
 * @covers     \filter_codelab\local\students
 * @covers     \filter_codelab\privacy\provider
 */
final class help_test extends \advanced_testcase {
    /**
     * A course with a page, a teacher and two students.
     *
     * @return array [context of the page, teacher, student 1, student 2, course]
     */
    protected function setup_course(): array {
        $gen = $this->getDataGenerator();
        $course = $gen->create_course();
        $page = $gen->create_module('page', ['course' => $course->id]);
        $teacher = $gen->create_and_enrol($course, 'editingteacher', ['firstname' => 'Vera']);
        $s1 = $gen->create_and_enrol($course, 'student', ['firstname' => 'Ana']);
        $s2 = $gen->create_and_enrol($course, 'student', ['firstname' => 'Milan']);
        return [\context_module::instance($page->cmid), $teacher, $s1, $s2, $course];
    }

    public function test_ask_answer_and_close(): void {
        global $DB;
        $this->resetAfterTest();
        [$context, $teacher, $s1, $s2] = $this->setup_course();
        $none = ['raised' => false, 'answered' => false, 'hint' => '', 'teacher' => ''];
        // Ana asks without a copy, then Milan with one.
        $this->setUser($s1);
        $this->assertSame($none, help::state($context->id, 'wabc'));
        $this->assertSame(['raised' => true] + $none, help::ask($context->id, 'wabc', true));
        $DB->set_field('filter_codelab_help', 'timeraised', time() - 60, ['userid' => $s1->id]);
        $this->setUser($s2);
        save_work::execute($context->id, 'wabc', 'print(1)', 'error');
        help::ask($context->id, 'wabc', true);
        // A second click keeps the place in the queue.
        $this->setUser($s1);
        help::ask($context->id, 'wabc', true);
        $this->assertSame(2, $DB->count_records('filter_codelab_help'));
        $this->setUser($teacher);
        $result = external_api::clean_returnvalue(
            get_class_work::execute_returns(),
            get_class_work::execute($context->id, 'wabc')
        );
        $this->assertSame([(int) $s1->id, (int) $s2->id], array_column($result['hands'], 'userid'));
        $this->assertSame(fullname($s1), $result['hands'][0]['fullname']);
        $this->assertTrue($result['cananswer']);
        $this->assertSame([], get_class_work::execute($context->id, 'wother')['hands']);
        $this->assertSame(['hands' => [['workkey' => 'wabc', 'count' => 2]]], help::hands($context->id));
        // A hint may be code: it is kept as written.
        $this->assertTrue(help::reply($context->id, 'wabc', $s1->id, ' for (i = 0; i<n; i++) ')['answered']);
        $this->assertTrue(help::reply($context->id, 'wabc', $s2->id)['answered']);
        // Answered already.
        $this->assertFalse(help::reply($context->id, 'wabc', $s1->id, 'again')['answered']);
        $this->assertSame(['hands' => []], help::hands($context->id));
        $this->setUser($s1);
        $answer = ['raised' => false, 'answered' => true, 'hint' => 'for (i = 0; i<n; i++)', 'teacher' => fullname($teacher)];
        $state = external_api::clean_returnvalue(help::state_returns(), help::state($context->id, 'wabc'));
        $this->assertSame($answer, $state);
        // The answer waits also after the page is opened again.
        $mine = external_api::clean_returnvalue(get_my_work::execute_returns(), get_my_work::execute($context->id));
        $this->assertSame([['workkey' => 'wabc'] + $answer], $mine['help']);
        // Asking again removes the old answer; lowering the hand removes the request.
        $this->assertSame(['raised' => true] + $none, help::ask($context->id, 'wabc', true));
        $this->assertSame($none, help::ask($context->id, 'wabc', false));
        $this->setUser($s2);
        $this->assertSame('', help::state($context->id, 'wabc')['hint']);
        $this->assertTrue(help::state($context->id, 'wabc')['answered']);
        $this->assertSame(1, $DB->count_records('filter_codelab_help'));
    }

    public function test_too_long_hint(): void {
        $this->resetAfterTest();
        [$context, $teacher, $s1] = $this->setup_course();
        $this->setUser($s1);
        help::ask($context->id, 'wabc', true);
        $this->setUser($teacher);
        // Letters are counted, not bytes.
        $this->expectException(\invalid_parameter_exception::class);
        try {
            help::reply($context->id, 'wabc', $s1->id, str_repeat('ž', help::MAX_HINT + 1));
        } finally {
            $this->assertTrue(help::reply($context->id, 'wabc', $s1->id, str_repeat('ž', help::MAX_HINT))['answered']);
        }
    }

    public function test_students_cannot_answer_or_count(): void {
        $this->resetAfterTest();
        [$context, , $s1, $s2] = $this->setup_course();
        $this->setUser($s1);
        help::ask($context->id, 'wabc', true);
        $this->setUser($s2);
        foreach (
            [fn() => help::reply($context->id, 'wabc', $s1->id, 'x'), fn() => help::hands($context->id)] as $call
        ) {
            try {
                $call();
                $this->fail('A student used a service of the teacher');
            } catch (\required_capability_exception $e) {
                $this->assertSame('nopermissions', $e->errorcode);
            }
        }
        // Another student's request is not theirs.
        $this->assertFalse(help::state($context->id, 'wabc')['raised']);
    }

    public function test_teachers_do_not_ask(): void {
        $this->resetAfterTest();
        [$context, $teacher] = $this->setup_course();
        $this->setUser($teacher);
        $this->expectException(\required_capability_exception::class);
        help::ask($context->id, 'wabc', true);
    }

    public function test_separate_groups(): void {
        global $DB;
        $this->resetAfterTest();
        [$context, , $s1, $s2, $course] = $this->setup_course();
        $gen = $this->getDataGenerator();
        $DB->set_field('course', 'groupmode', SEPARATEGROUPS, ['id' => $course->id]);
        $teacher = $gen->create_and_enrol($course, 'teacher');
        $group = $gen->create_group(['courseid' => $course->id]);
        $gen->create_group_member(['groupid' => $group->id, 'userid' => $teacher->id]);
        $gen->create_group_member(['groupid' => $group->id, 'userid' => $s1->id]);
        foreach ([$s1, $s2] as $s) {
            $this->setUser($s);
            help::ask($context->id, 'wabc', true);
        }
        $this->setUser($teacher);
        $this->assertSame(1, help::hands($context->id)['hands'][0]['count']);
        $this->assertSame([(int) $s1->id], array_column(get_class_work::execute($context->id, 'wabc')['hands'], 'userid'));
        $this->assertTrue(help::reply($context->id, 'wabc', $s1->id, 'x')['answered']);
        $this->expectException(\invalid_parameter_exception::class);
        help::reply($context->id, 'wabc', $s2->id, 'x');
    }

    public function test_copy_of_a_raised_hand_beyond_the_limit(): void {
        global $DB;
        $this->resetAfterTest();
        [$context, $teacher, $s1] = $this->setup_course();
        $this->setUser($s1);
        save_work::execute($context->id, 'wabc', 'print("old")');
        help::ask($context->id, 'wabc', true);
        $DB->set_field('filter_codelab_work', 'timemodified', time() - 1000);
        for ($i = 0; $i < get_class_work::MAX_COPIES; $i++) {
            $DB->insert_record('filter_codelab_work', (object) ['contextid' => $context->id, 'workkey' => 'wabc',
                'userid' => 1000000 + $i, 'code' => 'x', 'status' => '', 'timemodified' => time()]);
        }
        $this->setUser($teacher);
        $copies = get_class_work::execute($context->id, 'wabc')['copies'];
        $this->assertSame([['print("old")']], array_map(fn($c) => [$c['code']], $copies));
    }

    public function test_cleanup_and_deleted_course(): void {
        global $DB;
        $this->resetAfterTest();
        [$context, , $s1, $s2, $course] = $this->setup_course();
        foreach ([$s1, $s2] as $s) {
            $this->setUser($s);
            help::ask($context->id, 'wabc', true);
        }
        $old = time() - (help::KEEPDAYS * DAYSECS) - 60;
        $DB->set_field('filter_codelab_help', 'timemodified', $old, ['userid' => $s1->id]);
        (new task\cleanup_work())->execute();
        $this->assertEquals([$s2->id], $DB->get_fieldset_select('filter_codelab_help', 'userid', '1 = 1'));
        $this->setAdminUser();
        delete_course($course, false);
        $this->assertSame(0, $DB->count_records('filter_codelab_help'));
    }

    public function test_privacy(): void {
        global $DB;
        $this->resetAfterTest();
        [$context, $teacher, $s1, $s2] = $this->setup_course();
        foreach ([$s1, $s2] as $s) {
            $this->setUser($s);
            help::ask($context->id, 'wabc', true);
        }
        $this->setUser($teacher);
        help::reply($context->id, 'wabc', $s1->id, 'Look at line 3');
        $this->setUser();
        foreach ([$s1, $teacher] as $user) {
            $contexts = provider::get_contexts_for_userid($user->id)->get_contextids();
            $this->assertSame([$context->id], array_map('intval', $contexts));
            writer::reset();
            provider::export_user_data(new approved_contextlist($user, 'filter_codelab', [$context->id]));
            $data = writer::with_context($context)->get_data([get_string('privacy:pathhelp', 'filter_codelab')]);
            $this->assertCount(1, $data->requests);
            $this->assertSame('Look at line 3', $data->requests[0]->reply);
        }
        $users = new userlist($context, 'filter_codelab');
        provider::get_users_in_context($users);
        $this->assertEqualsCanonicalizing([$s1->id, $s2->id, $teacher->id], $users->get_userids());
        // The teacher goes: the student keeps the answer, without who gave it.
        provider::delete_data_for_users(new approved_userlist($context, 'filter_codelab', [$teacher->id]));
        $this->setUser($s1);
        $this->assertSame('', help::state($context->id, 'wabc')['teacher']);
        $this->assertSame('Look at line 3', help::state($context->id, 'wabc')['hint']);
        provider::delete_data_for_user(new approved_contextlist($s1, 'filter_codelab', [$context->id]));
        $this->assertSame(1, $DB->count_records('filter_codelab_help'));
        provider::delete_data_for_all_users_in_context($context);
        $this->assertSame(0, $DB->count_records('filter_codelab_help'));
    }
}
