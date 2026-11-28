<?php

declare(strict_types=1);

namespace ActivityPhp\Type\Validator\Traits;

use ActivityPhp\Type\Util;

trait LinkOrUrlObjectTrait
{
    /**
     * A callback function for validateListOrObject method
     *
     * Validate a reference with a Link or an Object with an URL
     */
    private function getLinkOrUrlObjectValidator(): callable
    {
        return static function ($item): bool {
            if (is_array($item)) {
                $item = Util::arrayToType($item);
            }

            if (
                is_object($item)
                && Util::isLinkOrUrlObject($item)
            ) {
                return true;
            }

            if (Util::validateUrl($item)) {
                return true;
            }

            return false;
        };
    }
}
