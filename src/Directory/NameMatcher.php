<?php

declare(strict_types=1);

namespace SchoolOs\ModuleApi\Directory;

/**
 * The host's matching of a typed person name to people (port), e.g. a sheet's teacher name to the staff: the names
 * compare by the installation's name key (case, accents, titles and hyphens do not count), and a shorter name matches a
 * longer one that holds it („Szabó Judit” → „dr. Kovácsné Szabó Judit”).
 */
interface NameMatcher
{
    /**
     * The people whose name the typed one matches (the caller accepts a single one only, so a looser match never pairs by guess).
     *
     * @param array<array-key,string> $people key → name
     * @return list<array-key> their keys, in `$people`'s order
     */
    public function find(string $name, array $people): array;

    /**
     * Suggestions for a name that matches nobody, the most alike first (the same surname, also misspelt; given names
     * equal or one starting the other; an initial). Only suggestions: never paired automatically.
     *
     * @param array<array-key,string> $people key → name
     * @return list<array-key> their keys
     */
    public function suggest(string $name, array $people, int $max = 3): array;
}
