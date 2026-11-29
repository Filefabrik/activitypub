<?php

declare(strict_types=1);

namespace ActivityPhp\Type\Validator\Traits;

use ActivityPhp\Type\Util;

trait TimeTrait
{
    /**
     * Validate an ENDTIME attribute value
     *
     */
    private function _validate(mixed $value): bool
    {
        // MUST be a valid xsd:dateTime
        return Util::validateDatetime($value);
    }
}
