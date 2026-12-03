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

namespace ActivityPhp\Server\Http;

use ActivityPhp\Exceptions\ValueExceptionActivityPub;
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
     * @param string $scheme     Only for testing purpose
     * @param bool   $forceFresh when false, use an existing webfinger, set false during testing
     *
     * @throws \ActivityPhp\Exceptions\ValueExceptionActivityPub
     * @throws \ActivityPhp\Exceptions\WebfingerException
     * @throws \GuzzleHttp\Exception\GuzzleException
     * @throws JsonException
     * @throws \Psr\Cache\InvalidArgumentException
     * @throws Exception
     */
    public static function get(string $handle, string $scheme = 'https', bool $forceFresh = true): WebFinger
    {
        $handle = self::sanitizeHandle($handle);
        // take from cache
        if (!$forceFresh && array_key_exists($handle, self::$webfingers)) {
            return self::$webfingers[$handle];
        }

        $matches = self::extractHandleFromUrl($handle);

        // Build a WebFinger URL
        $url = sprintf(
            self::WEBFINGER_URL,
            $scheme,
            $matches['host'] ?? throw new ValueExceptionActivityPub('missing host'),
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

        self::$webfingers[$handle] = WebFinger::fromArray($content);

        return self::$webfingers[$handle];
    }

    public static function sanitizeHandle(string $handle): string
    {
        return str_starts_with($handle, '@') ? substr($handle, 1) : $handle;
    }

    /**
     * @throws \ActivityPhp\Exceptions\WebfingerException
     * @//return array{0:string,1:string,2:string,3:string,host:string,port:string|null,user:string}
     * @return array{}|array{0: non-falsy-string, user: non-empty-string, 1: non-empty-string, host: non-empty-string, 2: non-empty-string, port?: non-falsy-string, 3?: non-falsy-string}
     */
    public static function extractHandleFromUrl(string $handle): array
    {
        $checkPattern = preg_match(self::handle_pattern, $handle, $matches);
        if (false === $checkPattern) {
            throw new WebfingerException(
                sprintf("WebFinger handle is malformed '%s'", $handle),
            );
        }

        // Unformat Mastodon handle @user@host => user@host
        return $matches;
    }

    /**
     * @param string                             $handle
     * @param \ActivityPhp\Server\Http\WebFinger $webfinger
     *
     * @return \ActivityPhp\Server\Http\WebFinger
     */
    public static function addWebfinger(string $handle, WebFinger $webfinger): WebFinger
    {
        $handle = self::sanitizeHandle($handle);

        return self::$webfingers[$handle] = $webfinger;
    }
}
