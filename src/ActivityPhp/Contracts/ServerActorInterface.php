<?php declare(strict_types=1);

namespace ActivityPhp\Contracts;

/**
 * not the data-type
 */
interface ServerActorInterface
{
    // bridged from Type Actor
    public function getPublicKeyPem(): null|false|string;
}
