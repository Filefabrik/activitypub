<?php

declare(strict_types=1);

namespace ActivityPhp\Type\Validator\Traits;

use ActivityPhp\Exceptions\ValueExceptionActivityPub;

trait StringTrait
{
    /**
     * Validate that a value is a string
     *
     * @throws \ActivityPhp\Exceptions\ValueExceptionActivityPub
     */
    private function validateString($value): bool
    {
        if (!is_string($value) || '' === $value) {
            throw new ValueExceptionActivityPub(
                sprintf(
                    'Value must be a non-empty string. Given: "%s"',
                    print_r($value, true),
                ),
            );
        }

        return true;
    }

}
