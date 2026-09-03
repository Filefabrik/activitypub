<?php

declare(strict_types=1);

namespace ActivityPhp\Type\Validator;

use ActivityPhp\Type\Core\AbstractActivityAbstract;
use ActivityPhp\Type\Util;
use ActivityPhp\Type\ValidatorInterface;

abstract class AbstractOriginValidator implements ValidatorInterface
{
    /**
     * Validate an origin value
     *
     * @param string|array|object $value
     * @param object              $container
     */
    public function validate($value, $container): bool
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
