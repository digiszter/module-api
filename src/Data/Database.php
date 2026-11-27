<?php

declare(strict_types=1);

namespace SchoolOs\ModuleApi\Data;

/**
 * The module's database access (port): prepared statements on the module's own tables ({@see \SchoolOs\ModuleApi\Manifest::$tables}).
 * Every value goes in as a `?` parameter, never into the SQL text. Rows come back as associative arrays of strings,
 * integers and nulls as the driver returns them.
 */
interface Database
{
    /**
     * The name to write into the SQL for one of the module's tables: its manifest name in an installation; a test host
     * may give the module copies under other names.
     *
     * @throws \OutOfBoundsException the table is not one of the manifest's
     */
    public function table(string $name): string;

    /**
     * @param list<scalar|null> $params
     * @return list<array<string,mixed>>
     */
    public function fetchAll(string $sql, array $params = []): array;

    /**
     * The first row, or null.
     *
     * @param list<scalar|null> $params
     * @return ?array<string,mixed>
     */
    public function fetchOne(string $sql, array $params = []): ?array;

    /**
     * An INSERT, UPDATE or DELETE; returns the number of affected rows.
     *
     * @param list<scalar|null> $params
     */
    public function execute(string $sql, array $params = []): int;

    /** The id of the last inserted row. */
    public function lastInsertId(): int;

    /**
     * Runs the function in one transaction: committed when it returns, rolled back when it throws (the exception goes
     * on). Inside a transaction already, it joins that one.
     *
     * @template T
     * @param callable():T $work
     * @return T
     */
    public function transaction(callable $work): mixed;

    /**
     * Saves the module's tables (all of them, or the given manifest names) into a backup file of the installation, as
     * the operators restore one, e.g. before the module empties them; `$label` (`a-z0-9_-`) starts the file's name.
     *
     * @param list<string> $tables
     * @return string the backup file's name
     * @throws \RuntimeException the backup could not be made (no file is left)
     */
    public function backup(string $label, array $tables = []): string;

    /**
     * Deletes the module's own backup files of the label ({@see backup()}) made more than `$days` days ago (a backup of
     * personal data is kept no longer than the installation's daily ones). Other backups are not touched.
     *
     * @return int how many were deleted
     */
    public function purgeBackups(string $label, int $days): int;
}
