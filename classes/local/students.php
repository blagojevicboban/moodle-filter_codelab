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

namespace filter_codelab\local;

/**
 * Which students a teacher sees in the class view.
 *
 * @package    filter_codelab
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class students {
    /**
     * With separate groups, a teacher who cannot see all groups gets only the students of their own groups.
     *
     * @param \context $context context of the page
     * @return array|null user ids of the teacher's groups (keys), or null for all students
     */
    public static function allowed(\context $context): ?array {
        global $USER;
        $coursecontext = $context->get_course_context(false);
        if (!$coursecontext) {
            return null;
        }
        $course = get_course($coursecontext->instanceid);
        if (
            groups_get_course_groupmode($course) != SEPARATEGROUPS
                || has_capability('moodle/site:accessallgroups', $context)
        ) {
            return null;
        }
        $allowed = [];
        foreach (groups_get_all_groups($course->id, $USER->id) as $group) {
            foreach (groups_get_members($group->id, 'u.id') as $member) {
                $allowed[$member->id] = true;
            }
        }
        return $allowed;
    }
}
