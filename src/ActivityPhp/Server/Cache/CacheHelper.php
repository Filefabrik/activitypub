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
    /**
     * @var null|CacheItemPoolInterface
     */
    protected static ?CacheItemPoolInterface $pool;

    /**
     * @var null|CacheConfiguration
     */
    protected static ?CacheConfiguration $config;

    /**
     * Inject a cache pool
     *
     * @param CacheConfiguration $config
     *
     * @throws Exception
     */
    public static function setPool(CacheConfiguration $config)
    {
        self::$config = $config;
        self::$pool   = $config->createPool();
    }

    /**
     * Set a cache item
     *
     * @param string $key
     * @param mixed  $value
     */
    public static function set(string $key, $value)
    {
        if (!is_null(self::$pool)) {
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
     *
     * @param string $value
     *
     * @return string
     */
    private static function key(string $value): string
    {
        return md5($value);
    }

    /**
     * Get a cache item content
     *
     * @return mixed
     * @throws InvalidArgumentException
     */
    public static function get(string $key)
    {
        if (!is_null(self::$pool)) {
            $item = self::$pool->getItem(
                self::key($key),
            );

            return $item->get();
        }
    }

    /**
     * Check that a cache item exists
     *
     * @param string $key
     *
     * @return bool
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
