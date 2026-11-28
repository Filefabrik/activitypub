<?php

declare(strict_types=1);

namespace ActivityPhp\Type\Validator\Traits;

use ActivityPhp\Type\Core\AbstractObjectType;
use ActivityPhp\Type\Util;

trait AttachmentTrait
{
    /**
     * A callback function for attachment validation
     *
     * Validate a reference with a Link, an Object with an URL
     * or an ObjectType
     */
    private function getAttachmentValidator(): callable
    {
        return static function ($item): bool {
            if (is_array($item)) {
                $item = Util::arrayToType($item);
            }

            if (is_object($item)) {
                if (Util::isLinkOrUrlObject($item)) {
                    return true;
                }

                return $item instanceof AbstractObjectType;
            }

            if (Util::validateUrl($item)) {
                return true;
            }

            return false;
        };
    }
}
