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

use ActivityPhp\Server;
use ActivityPhp\Type;
use ActivityPhp\Type\AbstractObject;
use ActivityPhp\Type\Extended\AbstractActor;
use Exception;
use GuzzleHttp\Exception\GuzzleException;

/**
 * \ActivityPhp\Server\ActorFactory provides a factory for server-side
 * actor.
 */
abstract class ActorFactory
{
    /**
     * @var null|Server
     */
    protected static ?Server $server;

    /**
     * Create an actor from its profile url
     *
     * @param string $url
     *
     * @return AbstractActor|AbstractObject
     * @throws Exception|GuzzleException if actor does not exist
     */
    public static function create(string $url): AbstractActor|AbstractObject
    {
        // Is it a local actor?
        if (self::isLocalRequest($url)) {
            return self::createLocalActor($url);
        }

        $content = json_decode(
            Server\Helper::getPreparedRequest()
                         ->get($url),
            true,
        );

        if (
            !is_array($content)
            || !count($content)
            || !isset($content['type'])
        ) {
            throw new Exception('Actor fetching failed');
        }

        // @todo check AbstractActor type
        $actor = Type::create($content['type'], $content);

        // An actor must have a set of properties to be a valid
        // ActivityPhp profile
        foreach (['id', 'preferredUsername'] as $property) {
            if ($actor->hasNotNull($property)) {
                continue;
            }

            throw new Exception(
                sprintf('Actor MUST have a "%s" property.', $property),
            );
        }

        return $actor;
    }

    /**
     * Check the Request url handles against the own host
     *
     * @param string $url
     *
     * @return bool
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
     * @param string $url
     *
     * @return AbstractObject|AbstractActor
     * @throws Exception
     */
    public static function createLocalActor(string $url): AbstractObject|AbstractActor
    {
        return Type::create([
            'id'                => $url,
            'type'              => 'Person',
            'preferredUsername' => self::extractHandle($url),
        ]);
    }

    /**
     * Parse an actor handle from a profile id
     *
     * @param string $url
     *
     * @return string
     * @throws Exception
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
            throw new Exception(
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
     *
     * @param Server $server
     */
    public static function setServer(Server $server): void
    {
        self::$server = $server;
    }
}
