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

namespace ActivityPhp\Server\Cache;

use ActivityPhp\Server\Configuration\CacheConfiguration;
use Exception;
use Psr\Cache\CacheItemPoolInterface;
use Psr\Cache\InvalidArgumentException;

/**
 * \ActivityPhp\Server\CacheHelper provides global helper methods for
 * cache manipulation.
 */
abstract class CacheHelper // implements CacheInterface
{
    protected static ?CacheItemPoolInterface $pool;

    protected static ?CacheConfiguration $config;

    /**
     * Inject a cache pool
     *
     *
     * @throws Exception
     */
    public static function setPool(CacheConfiguration $config): void
    {
        self::$config = $config;
        self::$pool   = $config->createPool();
    }

    /**
     * Set a cache item
     *
     * @param mixed  $value
     *
     * @throws \Psr\Cache\InvalidArgumentException
     * @throws \Psr\Cache\InvalidArgumentException
     */
    public static function set(string $key, $value)
    {
        if (self::$pool instanceof \Psr\Cache\CacheItemPoolInterface) {
            $item = self::$pool->getItem(
                self::key($key),
            );
            $item->set($value);
            $item->expiresAfter(
                self::$config->getTtl(),
            );
            self::$pool->save($item);
        }
    }

    /**
     * Normalize hash keys
     */
    private static function key(string $value): string
    {
        return md5($value);
    }

    /**
     * Get a cache item content
     *
     *
     * @throws \Psr\Cache\InvalidArgumentException
     */
    public static function get(string $key): mixed
    {
        if (self::$pool instanceof \Psr\Cache\CacheItemPoolInterface) {
            return self::$pool->getItem(
                self::key($key),
            )
                              ->get()
            ;
        }
    }

    /**
     * Check that a cache item exists
     *
     *
     * @throws InvalidArgumentException
     */
    public static function has(string $key): bool
    {
        if (is_null(self::$pool)) {
            return false;
        }

        return self::$pool->getItem(self::key($key))
                          ->isHit()
        ;
    }
}
