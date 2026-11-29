<?php declare(strict_types=1);

namespace ActivityPhp\Type\Validator\Traits;

use ActivityPhp\APObjectInterface;
use ActivityPhp\Type\Extended\Object\Relationship;
use ActivityPhp\Type\Util;
use ActivityPhp\Type\Validator\Support\AbstractValidator;

trait SubjectTrait
{
    /**
     * @var array<int,class-string<APObjectInterface>>
     */
    public static array $expectedClasses = [Relationship::class];

    /**
     * Validate subject value
     *
     *
     * @throws \ActivityPhp\Exceptions\ValueExceptionActivityPub
     * @throws \ActivityPhp\Exceptions\ValueExceptionActivityPub
     * @throws \ActivityPhp\Exceptions\ArchitectureException
     */
    public function validate(mixed $value, APObjectInterface $container): bool
    {
        // Container is a Relationship
        AbstractValidator::isSubclass(self::class, $container);

        // URL
        if (is_string($value)) {
            return Util::validateUrl($value);
        }

        if (is_array($value)) {
            $value = Util::arrayToType($value);
        }

        // Link or ObjectType
        if (is_object($value)) {
            return Util::validateLink($value) || Util::isObjectType($value);
        }

        return false;
    }
}
