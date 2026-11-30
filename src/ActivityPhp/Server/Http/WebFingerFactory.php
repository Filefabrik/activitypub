<?php

/*
 * This file is part of the ActivityPhp package.
 *
 * Copyright (c) landrok at github.com/landrok
 *
 * For the full copyright and license information, please see
 * <https://github.com/landrok/activitypub/blob/master/LICENSE>.
 */

namespace ActivityPhp\Server\Http;

use ActivityPhp\Server;
use ActivityPhp\Type\Util;
use Exception;

/**
 * A simple WebFinger discoverer tool
 */
final class WebFingerFactory
{
    public const string  WEBFINGER_URL  = '%s://%s%s/.well-known/webfinger?resource=acct:%s';
    private const string handle_pattern = '/^@?(?P<user>[\w\-\.]+)@(?P<host>[\w\.\-]+)(?P<port>:[\d]+)?$/';
    /**
     * @var null|Server
     */
    protected static $server;

    /**
     * @var array An array of key => value.
     * Keys are handle, values are WebFinger instances.
     */
    protected static $webfingers = [];

    /**
     * Get a profile via WebFinger protocol
     *
     * @param string $handle
     * @param string $scheme Only for testing purpose
     *
     * @throws \GuzzleHttp\Exception\GuzzleException
     * @throws \Psr\Cache\InvalidArgumentException
     * @throws \Exception
     * @throws \Exception
     * @throws \Exception
     * @throws \Exception
     * @return \ActivityPhp\Server\Http\WebFinger
     */
    public static function get(string $handle, string $scheme = 'https')
    {
        $checkPattern = preg_match(self::handle_pattern, $handle, $matches);
        if (false === $checkPattern) {
            throw new Exception(
                sprintf("WebFinger handle is malformed '%s'", $handle),
            );
        }

        // Unformat Mastodon handle @user@host => user@host
        $handle = str_starts_with($handle, '@')
            ? substr($handle, 1) : $handle;

        // Build a WebFinger URL
        $url = sprintf(
            self::WEBFINGER_URL,
            $scheme,
            $matches['host'],
            $matches['port'] ?? '',
            $handle,
        );

        $content = Util::decodeJson(
            Server\Helper::getPreparedRequest()
                         ->get($url),
        );

        if (0 === count($content)) {
            throw new \RuntimeException('WebFinger fetching has failed');
        }

        self::$webfingers[$handle] = new WebFinger($content);

        return self::$webfingers[$handle];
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
