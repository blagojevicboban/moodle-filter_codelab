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
 * Tests of filter_codelab/help: the delays of the polls and what a student sees.
 *
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
import test from 'node:test';
import assert from 'node:assert/strict';
import {readFileSync} from 'node:fs';

// Loaded without the Moodle modules it imports, as in classwork.test.mjs.
const source = readFileSync(new URL('../../amd/src/help-lazy.js', import.meta.url), 'utf8').replace(/^import .*;$/gm, '');
const {BACKOFF, WAIT_POLL, nextDelay, viewOf} =
    await import('data:text/javascript;base64,' + Buffer.from(source).toString('base64'));

test('the polls slow down after failures', () => {
    assert.equal(nextDelay(WAIT_POLL, 0), WAIT_POLL);
    assert.deepEqual([1, 2, 3, 9].map((n) => nextDelay(WAIT_POLL, n)), [...BACKOFF, BACKOFF[2]]);
});

test('what the student sees', () => {
    assert.equal(viewOf({raised: false, answered: false, hint: ''}), 'none');
    assert.equal(viewOf({raised: true, answered: false, hint: ''}), 'waiting');
    assert.equal(viewOf({raised: false, answered: true, hint: 'i<n'}), 'hint');
    assert.equal(viewOf({raised: false, answered: true, hint: ''}), 'done');
});
