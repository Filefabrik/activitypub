<?php

namespace ActivityPhpTest;

use ActivityPhp\Type\Extended\AbstractActor;

/**
 * Todo Check the Extending Type because its final
 */
final class MyCustomType extends AbstractActor
{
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
