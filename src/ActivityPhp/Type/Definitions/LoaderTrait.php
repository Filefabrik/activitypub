<?php

declare(strict_types=1);

namespace ActivityPhp\Type\Definitions;

use ActivityPhp\Type\Definitions\Support\Util;

trait LoaderTrait
{
    /**
     * @return string[]
     */
    public function getDefinitions(): array
    {
        $s = static::$definition;
        $p = self::$definiton;

        return Util::mergeDefinitions(parent::$definiton, static::$definition);
    }
}
