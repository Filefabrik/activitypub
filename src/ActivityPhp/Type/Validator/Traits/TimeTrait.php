<?php

declare(strict_types=1);

namespace ActivityPhp\Type\Validator\Traits;

use ActivityPhp\APObjectInterface;
use ActivityPhp\Type\Core\AbstractObjectType;
use ActivityPhp\Type\Util;
use Exception;

trait TimeTrait
{
    /**
     * Validate an ENDTIME attribute value
     *
     * @param string $value
     * @param mixed  $container
     *
     * @throws Exception
     */
    private function _validate(mixed $value, APObjectInterface  $container): bool
    {
        // Validate that container has an ObjectType type
        Util::subclassOfStrict($container, AbstractObjectType::class);

        // MUST be a valid xsd:dateTime
        return Util::validateDatetime($value);
    }
}
