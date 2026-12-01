<?php

declare(strict_types=1);

namespace ActivityPhp\Contracts;

interface CacheConfigurationInterface extends ConfigurationInterface
{
    public function set(string $key, mixed $value): static;

    public function get(string $key): mixed;
}
