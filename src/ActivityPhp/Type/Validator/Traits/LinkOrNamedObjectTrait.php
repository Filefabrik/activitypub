<?php

declare(strict_types=1);

namespace ActivityPhp\Type\Validator\Traits;

use ActivityPhp\Type\Util;

trait LinkOrNamedObjectTrait
{
    /**
     * A callback function for validateListOrObject method
     *
     * It validates a Link or a named object
     */
    private function getLinkOrNamedObjectValidator(): callable
    {
        return static function ($item): bool {
            if (is_string($item)) {
                return Util::validateUrl($item);
            }

            if (is_array($item)) {
                $item = Util::arrayToType($item);
            }

            if (is_object($item)) {
                Util::hasProperties($item, ['type'], true);

                // Validate Link type
                if ('Link' === $item->type) {
                    return Util::validateLink($item);
                }

                // Validate Object type
                Util::hasProperties($item, ['name'], true);

                return is_string($item->name);
            }

            return false;
        };
    }
}
