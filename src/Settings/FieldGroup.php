<?php

declare(strict_types=1);

namespace SchoolOs\ModuleApi\Settings;

use SchoolOs\ModuleApi\InvalidRegistration;

/** A titled group of editable settings ({@see Field}), with one sentence of help. */
final readonly class FieldGroup
{
    /** @var list<Field> */
    public array $fields;

    /** @param list<Field> $fields */
    public function __construct(public string $title, array $fields, public string $description = '')
    {
        if (trim($title) === '' || $fields === []) {
            throw new InvalidRegistration('A settings group has a title and fields');
        }
        $this->fields = $fields;
    }
}
