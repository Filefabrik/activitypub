<?php

declare(strict_types=1);
/*
 * This file is part of the ActivityPhp package.
 *
 * Copyright (c) landrok at github.com/landrok
 *
 * For the full copyright and license information, please see
 * <https://github.com/landrok/activitypub/blob/master/LICENSE>.
 */

namespace ActivityPhp\Server;

use ActivityPhp\Contracts\ServerActorInterface;
use ActivityPhp\Exceptions\ActorExceptionActivityPub;
use ActivityPhp\Server;
use ActivityPhp\Server\Actor\ActorFactory;
use ActivityPhp\Server\Http\WebFingerFactory as WebFinger;
use ActivityPhp\Type\Core\Interfaces\ActorInterface;
use ActivityPhp\Type\Util;
use Exception;
use GuzzleHttp\Exception\GuzzleException;

/**
 * A server-oriented actor object
 */
final class Actor implements ServerActorInterface
{
    private static string $pattern = '/^@?(?P<user>[\w\.\-]+)@(?P<host>[\w\.\-]+)(?P<port>:[\d]+)?$/';

    protected ActorInterface $actor;

    /**
     * Construct an Actor instance based upon a WebFinger discovery if
     * a handle-like is provided. Otherwise, it checks an ActivityPhp
     * profile id if it's an URL.
     *
     * @param string $handle URL or a WebFinger handle
     *
     * @throws \GuzzleHttp\Exception\GuzzleException
     * @throws Exception|\Psr\Cache\InvalidArgumentException
     */
    public function __construct(
        string $handle,
        private(set) readonly Server $server,
        private(set) readonly bool $forceFresh = true,
    ) {
        $url = null;

        // Is a valid handle?
        if (1 === preg_match(self::$pattern, $handle)) {
            // testing only
            $scheme = $this->server->configBoolean('instance.debug') ? 'http' : 'https';
            // testing take webfinger data from cache
            $webfinger = WebFinger::get($handle, $scheme, $this->forceFresh);
            $url       = $webfinger->getProfileId();
            // Is an id?
        } elseif (Util::validateUrl($handle)) {
            $url = $handle;
        }
        if (null === $url) {
            throw new ActorExceptionActivityPub(
                'Missing Url handle: '.print_r($handle, true),
            );
        }

        $this->createActor($url);
    }

    /**
     * Get ActivityStream Actor
     *
     * @throws Exception
     * @return ActorInterface|mixed
     * @deprecated use getActor or getActorProperty
     */
    public function get(null|string $property = null): mixed
    {
        return null === $property ? $this->getActor() :
            $this->getActor()
                 ->get($property)
        ;
    }

    public function getActor(): ActorInterface
    {
        return $this->actor;
    }

    /**
     * Build a profile
     *
     * @param string $url A profile id
     *
     * @throws Exception|GuzzleException|\Psr\Cache\InvalidArgumentException
     */
    private function createActor(string $url): void
    {
        ActorFactory::setServer($this->server);
        $this->actor = ActorFactory::create($url);
    }

    public function getActorProperty(string $property): mixed
    {
        return $this->actor->get($property);
    }

    /**
     * Get Actor's public key PEM
     *
     */
    public function getPublicKeyPem(): false|string|null
    {
        if (!isset($this->actor->publicKey['publicKeyPem']) || !is_array($this->actor->publicKey)) {
            $this->server->logger()
                         ?->info(
                             'Public key not found',
                             [$this->actor->toArray()],
                         )
            ;

            return false;
        }

        // todo actor pem object via validator
        return $this->actor->publicKey['publicKeyPem'];
    }

    /**
     * Get WebFinger bound to a profile
     *
     * @throws \GuzzleHttp\Exception\GuzzleException
     * @throws \Psr\Cache\InvalidArgumentException
     * @throws Exception
     */
    public function webfinger(): Http\WebFinger
    {
        // testing only
        $scheme = $this->server->config('instance.debug')
            ? 'http' : 'https';

        $handle = self::getHandle($this->actor);

        return WebFinger::get($handle, $scheme);
    }

    /**
     * Todo badly as static because of testing
     *
     * @param \ActivityPhp\Type\Core\Interfaces\ActorInterface $actor
     *
     * @return string
     */
    public static function getHandle(ActorInterface $actor): string
    {
        $port = null !== parse_url($actor->id, PHP_URL_PORT)
            ? ':'.parse_url($actor->id, PHP_URL_PORT)
            : '';

        return sprintf(
            '%s@%s%s',
            $actor->preferredUsername,
            parse_url($actor->id, PHP_URL_HOST),
            $port,
        );
    }

}
