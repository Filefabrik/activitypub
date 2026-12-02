<?php declare(strict_types=1);

namespace ActivityPhp\Type\Validator;

use ActivityPhp\Type;
use ActivityPhp\Type\Core\Interfaces\AbstractObjectInterface;
use ActivityPhp\Type\Extended\Activity\Offer;
use ActivityPhp\Type\Util;
use ActivityPhp\Type\ValidatorInterface;

final class RemoveObjectValidator implements ValidatorInterface
{
    /**
     * This must be an object in an Offer
     *
     * @throws \ActivityPhp\Exceptions\ValueExceptionActivityPub
     * @throws \ActivityPhp\Exceptions\ArchitectureException
     */
    public function validate(mixed $value, AbstractObjectInterface $container): bool
    {
        // Container is an ObjectType or a Link
        Util::subclassOfStrict(
            $container,
            [Type\Extended\Activity\Remove::class],

        );

        if (is_array($value) && array_key_exists('type', $value) && !Type\TypeResolver::exists($value['type'])) {
            return Util::validateUrl($value['type']);
        }

        return new ObjectValidator()->validate($value, $container);
    }
}
