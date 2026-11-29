<?php

declare(strict_types=1);

namespace ActivityPhp\Type\Validator\Traits;

use ActivityPhp\Type\Util;
use Closure;

trait CollectionItemsTrait
{
    /**
     * Validate that a list of items is valid
     */
    private function getCollectionItemsValidator(): Closure
    {
        return static function ($item): bool {
            if (is_string($item)) {
                return Util::validateUrl($item);
            }

            if (is_array($item)) {
                $item = Util::arrayToType($item);
            }

            if (!is_object($item)) {
                return false;
            }

            return Util::hasProperties($item, ['type'], true);
        };
    }
}
