<?php

declare(strict_types=1);

namespace ActivityPhp\Type\Core\Interfaces;

/**
 * todo maybe it is better to move up this interface
 * all Type or Validator Classes or something of this Activity Instance to ensure the class works with the system
 */
interface AbstractObjectInterface
{
    public function get(string $name): mixed;

    public function has(string $name): bool;
}
