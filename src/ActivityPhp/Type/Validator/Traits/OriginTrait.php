<?php declare(strict_types=1);

namespace ActivityPhp\Type\Validator\Traits;

use ActivityPhp\Type\Core\AbstractActivityAbstract;
use ActivityPhp\Type\Util;

trait OriginTrait
{
    /**
     * Validate an origin value
     *
     * @param string|array|object $value
     * @param object              $container
     *
     * @throws \Exception
     */
    private function _validate(mixed $value, object $container): bool
    {
        // Container is an Activity
        Util::subclassOf(
            $container,
            [AbstractActivityAbstract::class],
            true,
        );

        // URL
        if (is_string($value)) {
            return Util::validateUrl($value);
        }

        if (is_array($value)) {
            $value = Util::arrayToType($value);
        }

        // Link or Object
        if (is_object($value)) {
            return Util::validateLink($value)
                || Util::isObjectType($value);
        }

        return false;
    }
}
