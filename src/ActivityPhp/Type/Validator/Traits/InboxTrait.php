<?php

declare(strict_types=1);

namespace ActivityPhp\Type\Validator\Traits;

use ActivityPhp\Type\Core\Interfaces\AbstractObjectInterface;
use ActivityPhp\Type\Core\Interfaces\ActorInterface;
use ActivityPhp\Type\Core\OrderedCollection;
use ActivityPhp\Type\Core\OrderedCollectionPage;
use ActivityPhp\Type\Util;
use ActivityPhp\Type\Validator\Support\AbstractValidator;

trait InboxTrait
{
    /**
     * @var array<int,class-string<AbstractObjectInterface>>
     */
    public static array $expectedClasses = [ActorInterface::class];

    /**
     * Validate a inbox attribute value
     *
     * @param string|object $value
     * @param mixed         $container
     *
     * @throws \ActivityPhp\Exceptions\ArchitectureException
     * @todo Support indirect reference for followers attribute?
     */
    public function validate(mixed $value, AbstractObjectInterface $container): bool
    {
        // Validate that container is an AbstractActor type
        AbstractValidator::isSubclass(self::class, $container);

        if (is_string($value)) {
            return Util::validateUrl($value);
        }

        // An OrderedCollection
        return is_object($value) && $this->validateObject($value);
    }

    /**
     * Validate that it is an OrderedCollection
     *
     * @param object $collection
     *
     * @throws \ActivityPhp\Exceptions\ArchitectureException
     * @throws \ActivityPhp\Exceptions\ArchitectureException
     */
    protected function validateObject($collection): bool
    {
        return Util::subclassOf($collection, OrderedCollection::class) ||
            Util::subclassOf($collection, OrderedCollectionPage::class);
    }
}
