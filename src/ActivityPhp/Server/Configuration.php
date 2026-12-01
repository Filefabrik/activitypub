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

use ActivityPhp\Contracts\CacheConfigurationInterface;
use ActivityPhp\Contracts\DialectsConfigurationInterface;
use ActivityPhp\Contracts\HttpConfigurationInterface;
use ActivityPhp\Contracts\InstanceConfigurationInterface;
use ActivityPhp\Contracts\LoggerConfigurationInterface;
use ActivityPhp\Contracts\OntologiesConfigurationInterface;
use ActivityPhp\Exceptions\ConfigurationException;
use ActivityPhp\Server\Configuration\CacheConfiguration;
use ActivityPhp\Server\Configuration\DialectsConfiguration;
use ActivityPhp\Server\Configuration\HttpConfiguration;
use ActivityPhp\Server\Configuration\InstanceConfiguration;
use ActivityPhp\Server\Configuration\LoggerConfiguration;
use ActivityPhp\Server\Configuration\OntologiesConfiguration;
use JsonException;

/**
 * Server configuration dispatcher
 */
final class Configuration
{
    private const string CONFIG_NS_PATTERN = '\ActivityPhp\Server\Configuration\%sConfiguration';
    /**
     * Order is important!
     *
     * @var array|string[]
     */
    private static array                            $availableConfigs = [
        'cache',
        'logger',
        'instance',
        'http',
        'dialects',
        'ontologies',
    ];

    private array $bootedConfigs=[];

    protected null|HttpConfigurationInterface       $http             = null;
    protected null|InstanceConfigurationInterface   $instance         = null;
    protected null|LoggerConfigurationInterface     $logger           = null;
    protected null|CacheConfigurationInterface      $cache            = null;
    protected null|DialectsConfigurationInterface   $dialects         = null;
    protected null|OntologiesConfigurationInterface $ontologies       = null;

    /**
     * Dispatch configuration parameters
     *
     * @throws \ActivityPhp\Exceptions\ConfigurationException
     * @throws JsonException
     */
    public function dispatchParameters(array $params): void
    {
        // Create default configuration for each component
        foreach (self::$availableConfigs as $config) {
            if (isset($params[$config]) && !is_array($params[$config])) {
                throw new ConfigurationException(sprintf("Configuration value for '%s' must be an array", $config));
            }

            if (null === $this->$config) {
                $handler = sprintf(self::CONFIG_NS_PATTERN, ucfirst($config));

                $configItem=new $handler($params[$config] ?? []);
                // todo handler should set during a from Method
                $this->$config = $configItem;
            }

            // Clean params
            unset($params[$config]);
        }

        // Check if some parameters have been ignored.
        if (0 < count($params)) {
            throw new ConfigurationException(
                sprintf(
                    'Following configuration parameters have been ignored:%s%s',
                    "\n",
                    json_encode($params, JSON_THROW_ON_ERROR | JSON_PRETTY_PRINT),
                ),
            );
        }
    }

    /**
     * Get a configuration dedicated handler
     *
     * @throws \ActivityPhp\Exceptions\ConfigurationException
     */
    public function getConfig(
        string $parameter,
    ): CacheConfiguration|OntologiesConfiguration|InstanceConfiguration|HttpConfiguration|LoggerConfiguration|DialectsConfiguration|string|int|float|array|bool {
        // Get configuration identifier
        $xpt = explode('.', $parameter, 2);

        if (isset($this->{$xpt[0]})) {
            if (!isset($xpt[1])) {
                return $this->{$xpt[0]};
            }

            return $this->{$xpt[0]}->get($xpt[1]);
        }

        throw new ConfigurationException(sprintf("Configuration handler '%s' does not exist", $xpt[0]));
    }
}
