<?php

declare(strict_types=1);

namespace ActivityPhp\Type\Validator\Support;

use ActivityPhp\Type\Core\AbstractObjectType;
use ActivityPhp\Type\Util;
use Exception;

trait TraitValidateTime
{
    /**
     * Validate an ENDTIME attribute value
     *
     * @param string $value
     * @param mixed  $container
     *
     * @throws Exception
     */
    public function validate($value, $container): bool
    {
        // Validate that container has an ObjectType type
        Util::subclassOf($container, AbstractObjectType::class, true);

        // MUST be a valid xsd:dateTime
        return Util::validateDatetime($value);
    }
}
