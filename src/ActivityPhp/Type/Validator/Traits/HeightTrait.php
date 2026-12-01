<?php declare(strict_types=1);

namespace ActivityPhp\Type\Validator\Traits;

use ActivityPhp\Type\Core\Interfaces\AbstractObjectInterface;
use ActivityPhp\Type\Core\Link;
use ActivityPhp\Type\Extended\Object\Document;
use ActivityPhp\Type\Extended\Object\Image;
use ActivityPhp\Type\Util;
use ActivityPhp\Type\Validator\Support\AbstractValidator;

trait HeightTrait
{
    /**
     * @var array<int,class-string<AbstractObjectInterface>>
     */
    public static array $expectedClasses = [Link::class, Image::class, Document::class];

    /**
     * Validate height value
     *
     * @throws \ActivityPhp\Exceptions\ArchitectureException
     */
    public function validate(mixed $value, AbstractObjectInterface $container): bool
    {
        // Validate that container is a Link, an Image or a Document
        AbstractValidator::isSubclass(self::class, $container);

        // Must be a non-negative integer
        return Util::validateNonNegativeInteger($value);
    }
}
