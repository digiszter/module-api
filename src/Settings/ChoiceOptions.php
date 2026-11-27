<?php

declare(strict_types=1);

namespace SchoolOs\ModuleApi\Settings;

/** The options of a choice setting the module gives at run time ({@see Field::choice()}), e.g. from the host's registries. */
interface ChoiceOptions
{
    /**
     * The options of the field: stored value → label (a numeric value is an int key, as PHP keeps it).
     *
     * @return array<array-key,string>
     */
    public function options(string $key): array;
}
