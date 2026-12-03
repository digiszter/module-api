<?php

declare(strict_types=1);

namespace SchoolOs\ModuleApi\Data;

use SchoolOs\ModuleApi\InvalidRegistration;

/**
 * A manifest table whose row keeps a parent from being deleted ({@see \SchoolOs\ModuleApi\Registrar::parentDeleteBlocker()}):
 * the table holds a parent's id ({@see \SchoolOs\ModuleApi\Registrar::parentReference()}), the reason a refused deletion
 * names (e.g. „Van nyitott kérése”), and the matter as a sentence names it („… kimaradt, mert <matter> van”).
 */
final readonly class ParentDeleteBlocker
{
    public function __construct(public string $table, public string $reason, public string $matter)
    {
        if (preg_match('/^[a-z][a-z0-9_]{0,63}$/', $table) !== 1) {
            throw new InvalidRegistration("A table's name is lower-case letters, digits and _: $table");
        }
        if (trim($reason) === '' || trim($matter) === '') {
            throw new InvalidRegistration("The parent delete blocker $table needs a reason and a matter");
        }
    }
}
