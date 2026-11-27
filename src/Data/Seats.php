<?php

declare(strict_types=1);

namespace SchoolOs\ModuleApi\Data;

/**
 * The seats of a sign-up (port): a row of one of the module's tables counts the free seats of an item (`$free`) out of
 * its capacity (`$capacity`, NULL: no limit), keyed by some of its columns; taking and giving back a seat is one atomic
 * statement, so two students cannot take the last one. A sign-up that reads, checks and writes runs under the
 * student's named lock ({@see withStudentLock()}), so one student's two requests do not cross.
 */
interface Seats
{
    /**
     * Takes a seat of the row: the free seats go down by one if there is a free one. False when none is free (a row
     * without a limit has no free count: the caller does not take seats of it) or there is no such row.
     *
     * @param string $table a manifest table ({@see Database::table()})
     * @param array<string,int|string> $key column → value
     */
    public function take(string $table, array $key, string $free = 'szabad', string $capacity = 'keret'): bool;

    /**
     * Gives back `$count` seats of the row, never above its capacity.
     *
     * @param array<string,int|string> $key column → value
     * @return int 1 if the free seats grew; 0 if they were at the capacity, the row has no limit or there is no such row
     */
    public function give(string $table, array $key, int $count = 1, string $free = 'szabad', string $capacity = 'keret'): int;

    /**
     * Runs the function under the student's named lock of the scope (a database lock, released when it returns or
     * throws). When the lock cannot be had in `$timeout` seconds, a \RuntimeException with `$message`.
     *
     * @template T
     * @param callable():T $work
     * @return T
     */
    public function withStudentLock(string $scope, string $studentId, callable $work, int $timeout = 10,
        string $message = 'A foglalási zár nem szerezhető meg.'): mixed;
}
