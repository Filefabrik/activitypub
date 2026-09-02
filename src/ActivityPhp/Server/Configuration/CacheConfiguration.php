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

use Exception;
use Psr\Cache\CacheItemPoolInterface;

/**
 * Cache configuration stack
 */
final class CacheConfiguration extends AbstractConfiguration
{
    /**
     * @const default driver name
     */
    public const string DEFAULT_DRIVER = '\Symfony\Component\Cache\Adapter\FilesystemAdapter';

    /**
     * @var string Cache type
     */
    protected string $type = 'filesystem';

    /**
     * @var bool
     */
    protected bool $enabled = true;

    /**
     * @var string|CacheItemPoolInterface A cache pool or a driver name
     */
    protected CacheItemPoolInterface|string $pool = '\Symfony\Component\Cache\Adapter\FilesystemAdapter';

    /**
     * @var string Cache stream
     */
    protected string $stream;

    /**
     * @var int Time To live in seconds
     */
    protected int $ttl = 3600;

    /**
     * Dispatch configuration parameters
     *
     * @param array $params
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
     * @return CacheItemPoolInterface|null
     * @throws Exception
     */
    public function createPool(): ?CacheItemPoolInterface
    {
        if (is_string($this->pool) && !class_exists($this->pool)) {
            throw new Exception(
                sprintf("Cache pool driver does not exist. Given='%s'", $this->pool),
            );
        }

        if (!$this->enabled) {
            return null;
        }

        // Create a filesystem pool
        if (('filesystem' === $this->type) && ($this->pool === self::DEFAULT_DRIVER)) {
            return new $this->pool($this->ttl, 0, $this->stream);
        }

        // Instantiate a pool with a custom driver name
        if (is_string($this->pool)) {
            return new $this->pool();
        }

        // An instantiated pool has been given as parameter
        if ($this->pool instanceof CacheItemPoolInterface) {
            return $this->pool;
        }

        // An instantiated pool has been given as parameter but is not
        // Psr\Cache compliant
        if (
            is_object($this->pool)
            && !($this->pool instanceof CacheItemPoolInterface)
        ) {
            $message = sprintf(
                "Given cache instance '%s' does not respect '%s' definition.",
                get_class($this->pool),
                CacheItemPoolInterface::class,
            );

            throw new Exception($message);
        }

        // Finally throw an exception because cache configuration does
        // not satisfy requirements
        $message = sprintf(
            "Cache pool has not been instantiated. Given parameter '%s'",
            $this->pool,
        );

        throw new Exception($message);
    }

    /**
     * Get TTL value
     *
     * @return int
     */
    public function getTtl(): int
    {
        return $this->ttl;
    }
}
