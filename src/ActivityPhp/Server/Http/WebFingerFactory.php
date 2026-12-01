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

use ActivityPhp\Exceptions\WebfingerException;
use ActivityPhp\Server;
use ActivityPhp\Type\Util;
use Exception;
use JsonException;
use RuntimeException;

/**
 * A simple WebFinger discoverer tool
 */
final class WebFingerFactory
{
    public const string  WEBFINGER_URL = '%s://%s%s/.well-known/webfinger?resource=acct:%s';

    private const string handle_pattern = '/^@?(?P<user>[\w\-\.]+)@(?P<host>[\w\.\-]+)(?P<port>:[\d]+)?$/';

    /**
     * @var array<string,\ActivityPhp\Server\Http\WebFinger> An array of key => value.
     *                                                       Keys are handle, values are WebFinger instances.
     */
    private static array $webfingers = [];

    /**
     * Get a profile via WebFinger protocol
     *
     * @param string $scheme Only for testing purpose
     *
     * @throws \ActivityPhp\Exceptions\ValueExceptionActivityPub
     * @throws \ActivityPhp\Exceptions\WebfingerException
     * @throws \GuzzleHttp\Exception\GuzzleException
     * @throws JsonException
     * @throws \Psr\Cache\InvalidArgumentException
     * @throws Exception
     */
    public static function get(string $handle, string $scheme = 'https'): WebFinger
    {
        $checkPattern = preg_match(self::handle_pattern, $handle, $matches);
        if (false === $checkPattern) {
            throw new WebfingerException(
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
            throw new RuntimeException('WebFinger fetching has failed');
        }

        self::$webfingers[$handle] = new WebFinger($content);

        return self::$webfingers[$handle];
    }

}
