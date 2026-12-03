<?php declare(strict_types=1);

namespace ActivityPhp\Contracts;

use ActivityPhp\Type\Core\Interfaces\ActorInterface;

/**
 * not the data-type
 */
interface ServerActorInterface
{
    // bridged from Type Actor
    public function getPublicKeyPem(): null|false|string;

    /**
     * @param string|null $property
     *
     * @return mixed
     * @deprecated
     */
    public function get(?string $property = null): mixed;

    public function getActor(): ActorInterface;

    public function getActorProperty(string $property): mixed;
}
