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

use ActivityPhp\Server;
use ActivityPhp\Server\Http\Request;
use ActivityPhp\Server\Http\Request as HttpRequest;
use ActivityPhp\Type\Util;
use Exception;
use JsonException;
use RuntimeException;

/**
 * \ActivityPhp\Server\Helper provides global helper methods for a server
 * instance.
 */
abstract class Helper
{
    /**
     * An array of allowed Accept HTTP headers
     *
     * @see https://www.w3.org/TR/activitypub/#client-to-server-interactions
     *
     * @var string[]
     */
    protected static array $acceptHeaders = [
        'application/ld+json; profile="https://www.w3.org/ns/activitystreams"',
        'application/activity+json',
        '*/*',
    ];

    /**
     * Validate HTTP Accept headers
     *
     * @param array{}|array<string>|string|null $accept
     * @param bool                              $strict Strict mode
     *
     */
    public static function validateAcceptHeader(array|string|null $accept, bool $strict = false): bool
    {
        if (is_string($accept)) {
            $accept = [$accept];
        }

        if (is_array($accept) && 0 < count(array_intersect($accept, self::$acceptHeaders))) {
            return true;
        }

        if (!$strict) {
            return false;
        }

        throw new RuntimeException(
            sprintf(
                'HTTP Accept header error. Given: \'%s\'',
                implode((array)$accept),
            ),
        );
    }

    /**
     * Fetch JSON content from an URL
     *
     *
     * @throws \ActivityPhp\Exceptions\ValueExceptionActivityPub
     * @throws \GuzzleHttp\Exception\GuzzleException
     * @throws JsonException
     * @throws \Psr\Cache\InvalidArgumentException
     * @throws Exception
     */
    public static function fetch(string $url, float|int $timeout = 10.0): array
    {
        return Util::decodeJson(
            new HttpRequest($timeout)
                ->setMaxRetries(
                    Server::server()
                          ->config('http')
                          ->get('retries'),
                    Server::server()
                          ->config('http')
                          ->get('sleep'),
                )
                ->get($url),
        );
    }

    /**
     * @throws Exception
     */
    public static function getPreparedRequest(): HttpRequest
    {
        return new Request(
            Server::server()
                  ->config('http.timeout'),
            Server::server()
                  ->config('http.agent'),
            Server::server()
                  ->config('http.requestOptions'),
        );
    }
}
