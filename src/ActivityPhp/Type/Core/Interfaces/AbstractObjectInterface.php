<?php

declare(strict_types=1);

namespace ActivityPhp\Type\Core\Interfaces;

/**
 * todo maybe it is better to move up this interface
 * all Type or Validator Classes or something of this Activity Instance to ensure the class works with the system
 * @method string getType()
 * @method setType(string)
 */
interface AbstractObjectInterface
{
    public function get(string $name): mixed;

    public function has(string $name): bool;

    public function __get(string $name): mixed;

    public function __call(string $name, ?array $arguments = null);

    public function getAsInAsOuts(): array;

    public function toArray(): array;

    /**
     * @return array<int,string> the property keys of the Type-Class
     */
    public function getProperties(): array;

}
