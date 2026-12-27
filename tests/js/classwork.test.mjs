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
 * Tests of filter_codelab/classwork: the counts and the filters of the Class panel.
 *
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
import test from 'node:test';
import assert from 'node:assert/strict';
import {readFileSync} from 'node:fs';

// The module imports Moodle modules, which Node cannot load. The functions tested here use none of them and nothing
// runs when the module loads, so the module is loaded without its import lines.
const source = readFileSync(new URL('../../amd/src/classwork-lazy.js', import.meta.url), 'utf8').replace(/^import .*;$/gm, '');
const {FILTERS, BAR, countByStatus, filterCopies, anonymizer, barParts, withHands} =
    await import('data:text/javascript;base64,' + Buffer.from(source).toString('base64'));

const copies = [
    {userid: 1, status: 'ok'},
    {userid: 2, status: 'error'},
    {userid: 3, status: ''},
    {userid: 4, status: 'error'},
    {userid: 5, status: 'weird'},
];

test('every filter has a count, an unknown status counts as not run', () => {
    assert.deepEqual(countByStatus(copies), {all: 5, hand: 0, ok: 1, error: 2, '': 2, notstarted: 0});
    assert.deepEqual(countByStatus([]), {all: 0, hand: 0, ok: 0, error: 0, '': 0, notstarted: 0});
    assert.deepEqual(countByStatus(copies, [{userid: 6}, {userid: 7}]).notstarted, 2);
    assert.deepEqual(Object.keys(countByStatus([])).sort(), [...FILTERS].sort());
});

test('a filter shows the copies with its status, in their order', () => {
    const ids = (filter) => filterCopies(copies, filter).map((c) => c.userid);
    assert.deepEqual(ids('all'), [1, 2, 3, 4, 5]);
    assert.deepEqual(ids('ok'), [1]);
    assert.deepEqual(ids('error'), [2, 4]);
    assert.deepEqual(ids(''), [3, 5]);
});

test('the counts match the filters', () => {
    const counts = countByStatus(copies);
    for (const filter of FILTERS.filter((f) => f !== 'notstarted')) {
        assert.equal(filterCopies(copies, filter).length, counts[filter], `filter '${filter}'`);
    }
});

test('projector mode: numbers in the order of the ids, kept when the class changes', () => {
    const numbers = anonymizer();
    numbers([{userid: 30}, {userid: 10}, {userid: 20}]);
    assert.deepEqual([10, 20, 30].map(numbers.number), [1, 2, 3]);
    // A refresh with a new student (a smaller id): the others keep their numbers, the new one gets the next.
    numbers([{userid: 5}, {userid: 30}, {userid: 10}]);
    assert.deepEqual([10, 20, 30, 5].map(numbers.number), [1, 2, 3, 4]);
    assert.equal(numbers.number('20'), 2);
    assert.equal(numbers.number(99), 0);
});

test('bar of the class: the shares of the statuses with students, in their order', () => {
    const parts = barParts(countByStatus(copies, [{userid: 6}, {userid: 7}, {userid: 8}]));
    assert.deepEqual(parts.map((p) => p.key), ['ok', 'error', '', 'notstarted']);
    assert.deepEqual(parts.map((p) => p.count), [1, 2, 2, 3]);
    assert.deepEqual(parts.map((p) => p.percent), [12.5, 25, 25, 37.5]);
    assert.deepEqual(barParts(countByStatus([{status: 'ok'}])), [{key: 'ok', count: 1, percent: 100}]);
    assert.deepEqual(barParts(countByStatus([])), []);
    assert.ok(BAR.every((key) => FILTERS.includes(key)));
});

test('raised hands: who waits longest first, also without a copy, then the other copies', () => {
    const hands = [{userid: 9, fullname: 'Ana', timeraised: 100}, {userid: 4, fullname: 'Milan', timeraised: 200}];
    const cards = withHands(copies, hands, 'original');
    assert.deepEqual(cards.map((c) => c.userid), [9, 4, 1, 2, 3, 5]);
    assert.deepEqual(cards[0], {userid: 9, fullname: 'Ana', code: 'original', status: '', timemodified: 100, hand: 100,
        nocopy: true});
    assert.equal(cards[1].status, 'error');
    // The student without a copy is counted as not started (they are in that list), not as not run.
    const counts = countByStatus(cards, [{userid: 9}]);
    assert.deepEqual(counts, {all: 6, hand: 2, ok: 1, error: 2, '': 2, notstarted: 1});
    assert.deepEqual(filterCopies(cards, 'hand').map((c) => c.userid), [9, 4]);
    assert.deepEqual(filterCopies(cards, '').map((c) => c.userid), [3, 5]);
    assert.equal(barParts(counts).reduce((sum, part) => sum + part.count, 0), 6);
    assert.deepEqual(withHands(copies, [], 'original'), copies);
});
