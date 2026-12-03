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

namespace ActivityPhp\Server\Actor;

use ActivityPhp\Exceptions\ActorExceptionActivityPub;
use ActivityPhp\Server;
use ActivityPhp\Type;
use ActivityPhp\Type\Core\Interfaces\ActorInterface;
use ActivityPhp\Utils\JsonDecode;
use Exception;
use GuzzleHttp\Exception\GuzzleException;
use RuntimeException;

/**
 * \ActivityPhp\Server\ActorFactory provides a factory for server-side actor.
 */
abstract class ActorFactory
{
    protected static ?Server $server;

    /**
     * think that is bullshit, never testable because of requesting
     * Create an actor object from its profile url
     *
     * @throws Exception|GuzzleException|\Psr\Cache\InvalidArgumentException if actor does not exist
     */
    public static function create(string $url): ActorInterface
    {
        // Is it a local actor?
        if (self::isLocalRequest($url)) {
            return self::createLocalActor($url);
        }

        $jsonData = Server\Helper::getPreparedRequest()
                                 ->get($url)
        ;
        $content  = JsonDecode::toArray($jsonData);

        if (0 === count($content) || !isset($content['type'])) {
            throw new RuntimeException('Actor fetching failed');
        }

        $actor = Type::createActor($content['type'], $content);

        // An actor must have a set of properties to be a valid
        // ActivityPhp profile
        foreach (['id', 'preferredUsername'] as $property) {
            // todo, validate id and preferredUsername;
            if ($actor->hasNotNull($property)) {
                continue;
            }

            throw new ActorExceptionActivityPub(
                sprintf('Actor MUST have a "%s" property.', $property),
            );
        }

        return $actor;
    }

    /**
     * Check the Request url handles against the own host
     *
     * @throws Exception
     */
    public static function isLocalRequest(string $url): bool
    {
        return parse_url($url, PHP_URL_HOST) == self::$server->config('instance.host')
            && parse_url($url, PHP_URL_PORT) == self::$server->config('instance.port');
    }

    /**
     * Create an actor type from a profile id
     *
     * @param string      $url
     * @param string|null $actorsType
     *
     * @throws \ActivityPhp\Exceptions\ActorExceptionActivityPub
     * @throws \ActivityPhp\Exceptions\ConfigurationException
     * @throws \ActivityPhp\Exceptions\ValueExceptionActivityPub
     * @return \ActivityPhp\Type\Core\Interfaces\ActorInterface
     */
    public static function createLocalActor(string $url, ?string $actorsType = null): ActorInterface
    {
        $createArray = [
            'id'                => $url,
            'type'              => $actorsType ?? 'Person',
            'preferredUsername' => self::extractHandle($url),
        ];

        // todo, can be also other Actors Type, load the Actors-Type from a Table or something
        return Type::createActor($createArray['type'], $createArray);
    }

    /**
     * Parse an actor handle from a profile id
     * todo move out pattern
     *
     * @throws ActorExceptionActivityPub
     * @throws \ActivityPhp\Exceptions\ConfigurationException
     */
    public static function extractHandle(string $url): string
    {
        $pattern = self::$server->config('instance.actorPath');
        $pattern = str_replace(
            ['<handle>', '@'],
            ['([\w\d\-]+)', '\@'],
            $pattern,
        );

        if (!preg_match("#{$pattern}#", $url, $matches)) {
            throw new ActorExceptionActivityPub(
                sprintf(
                    'Failed to extract username from URL "%s", pattern="%s"',
                    $url,
                    $pattern,
                ),
            );
        }

        return $matches[1];
    }

    /**
     * Inject a server instance
     */
    public static function setServer(Server $server): void
    {
        self::$server = $server;
    }
}
