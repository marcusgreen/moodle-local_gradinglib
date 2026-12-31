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

namespace local_gradinglib;

/**
 * Tests for the filling repository, on the table of core's rubric.
 *
 * @package    local_gradinglib
 * @category   test
 * @copyright  2026 Marcus Green
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
#[\PHPUnit\Framework\Attributes\CoversClass(filling_repository::class)]
final class filling_repository_test extends \advanced_testcase {
    /** @var string */
    private const TABLE = 'gradingform_rubric_fillings';

    /**
     * Returns an instance's fillings as [level id, remark], keyed by criterion id.
     *
     * @param filling_repository $repository
     * @param int $instanceid
     * @return array
     */
    private function stored(filling_repository $repository, int $instanceid): array {
        $values = array_map(
            fn($filling) => [$filling['levelid'] === null ? null : (int)$filling['levelid'], $filling['remark']],
            $repository->load($instanceid)
        );
        ksort($values);
        return $values;
    }

    /**
     * Saving adds, changes, clears and removes fillings, and leaves other instances alone.
     */
    public function test_save(): void {
        $this->resetAfterTest();
        $repository = new filling_repository(self::TABLE);
        $repository->save(2, [], [10 => ['levelid' => 9, 'remark' => 'Other']]);
        $repository->save(1, [], [
            10 => ['levelid' => 100, 'remark' => 'First'],
            11 => ['levelid' => 110, 'remark' => 'Second'],
            12 => ['levelid' => 120, 'remark' => 'Third'],
        ]);
        $before = $repository->load(1);

        $repository->save(1, $before, [
            // The remark is not submitted, so it stays.
            10 => ['levelid' => 101],
            // A null clears the field.
            11 => ['levelid' => null, 'remark' => 'Changed'],
            13 => ['levelid' => 130, 'remark' => 'New'],
        ]);
        $this->assertSame(
            [10 => [101, 'First'], 11 => [null, 'Changed'], 13 => [130, 'New']],
            $this->stored($repository, 1)
        );
        $this->assertSame($before[10]['id'], $repository->load(1)[10]['id']);
        $this->assertSame([10 => [9, 'Other']], $this->stored($repository, 2));
    }

    /**
     * Fillings can be copied to another instance, and deleted for some or all criteria.
     */
    public function test_copy_and_delete(): void {
        $this->resetAfterTest();
        $repository = new filling_repository(self::TABLE);
        $repository->save(1, [], [10 => ['levelid' => 1, 'remark' => 'A'], 11 => ['levelid' => 2, 'remark' => 'B']]);
        $repository->copy($repository->load(1), 2);
        $repository->copy([], 3);
        $this->assertSame($this->stored($repository, 1), $this->stored($repository, 2));
        $this->assertSame([], $repository->load(3));

        $repository->delete(1, []);
        $this->assertCount(2, $repository->load(1));
        $repository->delete(1, [10]);
        $this->assertSame([11], array_keys($repository->load(1)));
        $repository->delete(1);
        $this->assertSame([], $repository->load(1));
        $this->assertCount(2, $repository->load(2));
    }

    /**
     * Deleting a definition's fillings covers all its instances and no others.
     */
    public function test_delete_for_definition(): void {
        global $DB;
        $this->resetAfterTest();
        $repository = new filling_repository(self::TABLE);
        $instances = [];
        foreach ([1, 1, 2] as $definitionid) {
            $id = $DB->insert_record('grading_instances', ['definitionid' => $definitionid, 'raterid' => 2, 'timemodified' => 1]);
            $repository->save($id, [], [10 => ['levelid' => 1, 'remark' => '']]);
            $instances[] = $id;
        }
        $repository->delete_for_definition(1);
        $this->assertSame([0, 0, 1], array_map(fn($id) => count($repository->load($id)), $instances));
    }
}
