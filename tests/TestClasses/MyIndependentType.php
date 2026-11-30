<?php

namespace ActivityPhpTest\TestClasses;

use ActivityPhp\Type\Core\AbstractObjectType;
use ActivityPhp\Type\Core\Interfaces\ActorInterface;

/**
 * Todo Check the Extending Type because its final
 * Never extend to final classes build own
 */
final class MyIndependentType extends AbstractObjectType implements ActorInterface
{

    /**
     * Only for Persons and groups
     * Can also be a service
     * todo check type, in testing also works with groups
     *
     * @var string
     */
    protected string $type = 'isIndependent';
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
