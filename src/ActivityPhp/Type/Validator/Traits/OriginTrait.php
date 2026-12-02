<?php declare(strict_types=1);

namespace ActivityPhp\Type\Validator\Traits;

use ActivityPhp\Type\Core\Interfaces\AbstractObjectInterface;
use ActivityPhp\Type\Core\Interfaces\ActivityInterface;
use ActivityPhp\Type\Core\Interfaces\IntransitiveActivityInterface;
use ActivityPhp\Type\Util;

trait OriginTrait
{
    /**
     * Validate an origin value
     *
     * @throws \ActivityPhp\Exceptions\ArchitectureException
     * @throws \ActivityPhp\Exceptions\ValueExceptionActivityPub
     */
    private function _validate(mixed $value, AbstractObjectInterface $container): bool
    {
        // Container is an Activity
        Util::subclassOfStrict(
            $container,
            [IntransitiveActivityInterface::class, ActivityInterface::class],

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
            return Util::validateLink($value) || Util::isObjectType($value);
        }

        return false;
    }
}
