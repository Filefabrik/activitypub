<?php

/*
 * This file is part of the ActivityPhp package.
 *
 * Copyright (c) landrok at github.com/landrok
 *
 * For the full copyright and license information, please see
 * <https://github.com/landrok/activitypub/blob/master/LICENSE>.
 */

namespace ActivityPhp\Server\Configuration;

use ActivityPhp\Contracts\CacheConfigurationInterface;
use Exception;
use Psr\Cache\CacheItemPoolInterface;
use Symfony\Component\Cache\Adapter\FilesystemAdapter;

/**
 * Cache configuration stack
 */
final class CacheConfiguration extends AbstractConfiguration implements CacheConfigurationInterface
{
    /**
     * @const default driver name
     */
    public const string DEFAULT_DRIVER = FilesystemAdapter::class;

    /**
     * @var string Cache type
     */
    protected(set) string $type = 'filesystem';

    protected bool $enabled = true;

    /**
     * @var string|CacheItemPoolInterface A cache pool or a driver name
     */
    protected string|CacheItemPoolInterface $pool = self::DEFAULT_DRIVER;

    /**
     * @var null|string Cache stream
     */
    protected ?string $stream = null;

    /**
     * @var int Time To live in seconds
     */
    protected int $ttl = 3600;

    /**
     * Dispatch configuration parameters
     *
     *
     * @throws Exception
     * @throws Exception
     */
    public function __construct(array $params = [])
    {
        parent::__construct($params);

        if (!isset($params['stream'])) {
            $this->stream = getcwd().'/cache';
        }
    }

    /**
     * Create cache pool instance
     *
     * @throws Exception
     */
    public function createPool(): ?CacheItemPoolInterface
    {
        if (!$this->enabled) {
            return null;
        }

        if (is_string($this->pool)) {
            if (!class_exists($this->pool)) {
                throw new Exception(
                    sprintf("Cache pool driver does not exist. Given='%s'", $this->pool),
                );
            }
            // todo bad class creation call
            // Create a filesystem pool
            if ('filesystem' === $this->type && self::DEFAULT_DRIVER === $this->pool) {
                return new $this->pool($this->ttl, 0, $this->stream);
            }

            // Instantiate a pool with a custom driver name
            return new $this->pool();
        }

        // An instantiated pool has been given as parameter
        return $this->pool;
    }

    /**
     * Get TTL value
     *
     */
    public function getTtl(): int
    {
        return $this->ttl;
    }
}
