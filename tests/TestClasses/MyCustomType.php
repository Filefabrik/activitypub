<?php

namespace ActivityPhpTest\TestClasses;

use ActivityPhp\Type\Core\AbstractObjectType;
use ActivityPhp\Type\Core\Interfaces\ActorInterface;
use ActivityPhp\Type\Core\Support\ActorTrait;

/**
 * Todo Check the Extending Type because its final
 * Never extend to final classes build own
 */
final class MyCustomType extends AbstractObjectType implements ActorInterface
{
    use ActorTrait;

    /**
     * Only for Persons and groups
     * Can also be a service
     * todo check type, in testing also works with groups
     * @var string
     */
    protected string $type = 'Person';
    /**
     * A custom property
     *
     * @var null|string
     */
    protected null|string $customProperty = null;

    /**
     * A custom property without any validator
     *
     * @var mixed
     */
    protected mixed $customFreeProperty = null;
}
