<?php

declare(strict_types=1);

namespace ActivityPhp\Type\Core\Interfaces;

interface AbstractObjectInterface
{
    public function get(string $name): mixed;

    public function has(string $name): bool;
}
