<?php

declare(strict_types=1);

namespace ActivityPhp\Type\Definitions\Support;

use ActivityPhp\Type\Definitions\AbstractDefinitions;
use UnexpectedValueException;

final class Util
{
    /**
     * @param class-string<AbstractDefinitions> ...$definitions
     *
     * @return string[]
     */
    public static function mergeDefinitions(...$definitions): array
    {
        $foundDefinitions = [];

        foreach ($definitions as $definition) {
            if (class_exists($definition)) {
                if (is_subclass_of($definition, AbstractDefinitions::class)) {
                    // has interface than call
                    $loadDefs         = $definition::getDefinitions();
                    $foundDefinitions = [...$foundDefinitions, ...$loadDefs];
                }
            } else {
                throw new UnexpectedValueException('bullshit util');
            }
        }

        return $foundDefinitions;
    }
}
