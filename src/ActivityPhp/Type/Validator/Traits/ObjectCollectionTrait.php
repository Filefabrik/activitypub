<?php

declare(strict_types=1);

namespace ActivityPhp\Type\Validator\Traits;

trait ObjectCollectionTrait
{
    /**
     * Validate a list of Collection
     *
     * @param callable $callback A dedicated validator
     */
    private function validateObjectCollection(array $collection, callable $callback): bool
    {
        foreach ($collection as $item) {
            if ($callback($item)) {
                continue;
            }

            return false;
        }

        return true;
    }
}
