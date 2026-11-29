<?php declare(strict_types=1);

namespace ActivityPhp\Type\Validator\Traits;

use ActivityPhp\APObjectInterface;
use ActivityPhp\Type\Core\AbstractActivityAbstract;
use ActivityPhp\Type\Util;

trait OriginTrait
{
    /**
     * Validate an origin value
     *
     * @param mixed                          $value
     * @param \ActivityPhp\APObjectInterface $container
     *
     * @throws \ActivityPhp\Exceptions\ArchitectureException
     * @throws \ActivityPhp\Exceptions\ValueExceptionActivityPub
     * @return bool
     */
    private function _validate(mixed $value, APObjectInterface $container): bool
    {
        // Container is an Activity
        Util::subclassOfStrict(
            $container,
            [AbstractActivityAbstract::class],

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
