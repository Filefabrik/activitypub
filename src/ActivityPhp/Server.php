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

namespace ActivityPhp;

use ActivityPhp\Contracts\ServerActorInterface;
use ActivityPhp\Server\Actor;
use ActivityPhp\Server\Actor\Inbox;
use ActivityPhp\Server\Actor\Outbox;
use ActivityPhp\Server\Cache\CacheHelper;
use ActivityPhp\Server\Configuration;
use Exception;
use Psr\Log\LoggerInterface;

/**
 * \ActivityPhp\Server is the entry point for server processes.
 */
final class Server
{
    private static Server $singleton;

    /**
     * @var array<string,ServerActorInterface>
     */
    private array $actors = [];

    /**
     * @var array<Inbox>
     */
    private array $inboxes = [];

    /**
     * @var array<Outbox>
     */
    private array $outboxes = [];

    private ?LoggerInterface $logger;

    private Configuration $configuration;

    /**
     * Server constructor
     *
     * @param array<string,mixed> $config Server configuration
     *
     * @throws Exception
     */
    public function __construct(array $config = [])
    {
        self::$singleton     = $this;
        $this->configuration = new Configuration();
        $this->configuration->dispatchParameters($config);
        $this->logger = $this->config('logger')
                             ->createLogger()
        ;

        CacheHelper::setPool($this->config('cache'));
    }

    /**
     * Get a configuration handler
     *
     * @throws \ActivityPhp\Exceptions\ConfigurationException
     */
    public function config(string $parameter): mixed
    {
        return $this->configuration->getConfig($parameter);
    }

    /**
     * Get server instance with a static call
     * Todo named preconfigured server-Instances
     * Todo that is bullshit with singleton
     *
     * @param array<string,string|int|array<string>> $settings
     *
     * @throws Exception
     */
    public static function server(array $settings = []): self
    {
        return self::$singleton ??= new self($settings);
    }

    /**
     * @throws \ActivityPhp\Exceptions\ConfigurationException
     */
    public function configBoolean(string $parameter): bool
    {
        return (bool)$this->configuration->getConfig($parameter);
    }

    /**
     * Get an inbox instance
     * It's a local instance
     *
     * @param string $handle An actor name
     *
     * @throws \GuzzleHttp\Exception\GuzzleException
     * @throws \Psr\Cache\InvalidArgumentException
     * @throws Exception
     */
    public function inbox(string $handle): Inbox
    {
        $this->logger()
             ?->info($handle.':'.__METHOD__)
        ;

        if (!isset($this->inboxes[$handle])) {
            // Build actor
            $actor = $this->actor($handle);

            $this->inboxes[$handle] = new Inbox($actor, $this);
        }

        return $this->inboxes[$handle];
    }

    /**
     * Get logger instance
     */
    public function logger(): ?LoggerInterface
    {
        return $this->logger;
    }

    /**
     * Build a server-oriented actor object
     *
     *
     * @throws \GuzzleHttp\Exception\GuzzleException
     * @throws \Psr\Cache\InvalidArgumentException
     */
    public function actor(string $handle, bool $forceFresh = true): ServerActorInterface
    {
        $this->logger()
             ?->info($handle.':'.__METHOD__)
        ;

        // todo maybe re-create or remove the old handle
        if (!isset($this->actors[$handle])) {
            $this->actors[$handle] = new Actor($handle, $this, $forceFresh);
        }

        return $this->actors[$handle];
    }

    /**
     * Get an outbox instance
     * It may be a local or a distant outbox.
     *
     *
     * @throws \GuzzleHttp\Exception\GuzzleException
     * @throws \Psr\Cache\InvalidArgumentException
     * @throws Exception
     */
    public function outbox(string $handle): Outbox
    {
        $this->logger()
             ?->info($handle.':'.__METHOD__)
        ;

        if (!isset($this->outboxes[$handle])) {
            // Build actor
            $actor = $this->actor($handle);

            $this->outboxes[$handle] = new Outbox($actor, $this);
        }

        return $this->outboxes[$handle];
    }
}
