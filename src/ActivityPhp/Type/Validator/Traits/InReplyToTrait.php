<?php declare(strict_types=1);

namespace ActivityPhp\Type\Validator\Traits;

use ActivityPhp\APObjectInterface;
use ActivityPhp\Type\Core\AbstractObjectType;
use ActivityPhp\Type\Util;

trait InReplyToTrait
{
    /**
     * Validate inReplyTo value
     *
     *
     * @throws \ActivityPhp\Exceptions\ArchitectureException
     * @throws \ActivityPhp\Exceptions\ValueExceptionActivityPub
     */
    private function _validate(mixed $value, APObjectInterface $container): bool
    {
        // Container is an ObjectType
        Util::subclassOfStrict($container, AbstractObjectType::class);

        // null
        if (null === $value) {
            return true;
        }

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
