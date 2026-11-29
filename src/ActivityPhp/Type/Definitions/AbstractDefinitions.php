<?php

declare(strict_types=1);

namespace ActivityPhp\Type\Definitions;

abstract class AbstractDefinitions
{
    /**
     * @var array|string[]
     */
    static protected array $definitions = [];

    public static function getDefinitions(): array
    {
        return static::$definitions;
    }
}
