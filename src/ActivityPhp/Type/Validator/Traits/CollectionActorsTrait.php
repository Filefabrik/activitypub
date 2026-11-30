<?php

declare(strict_types=1);

namespace ActivityPhp\Type\Validator\Traits;

use ActivityPhp\Type\Core\Interfaces\ActorInterface;
use ActivityPhp\Type\Util;

trait CollectionActorsTrait
{
    /**
     * Validate that a list of items are actors
     */
    private function getCollectionActorsValidator(): callable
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
            // id must be filled
            if ($item instanceof ActorInterface) {
                return null !== $item->id;
            }

            return Util::validateLink($item);
        };
    }
}
