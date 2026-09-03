<?php

namespace ActivityPhpTest;

use ActivityPhp\Type\Extended\Actor\AbstractPerson;

final class MyCustomType extends AbstractPerson
{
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
