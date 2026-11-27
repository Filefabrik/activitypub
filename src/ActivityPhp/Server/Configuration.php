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

use ActivityPhp\Server\Configuration\CacheConfiguration;
use ActivityPhp\Server\Configuration\DialectsConfiguration;
use ActivityPhp\Server\Configuration\HttpConfiguration;
use ActivityPhp\Server\Configuration\InstanceConfiguration;
use ActivityPhp\Server\Configuration\LoggerConfiguration;
use ActivityPhp\Server\Configuration\OntologiesConfiguration;
use Exception;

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
    private static array $availableConfigs = [
        'cache',
        'logger',
        'instance',
        'http',
        'dialects',
        'ontologies',
    ];
    /**
     * @var null|HttpConfiguration
     */
    protected null|HttpConfiguration $http = null;
    /**
     * @var null|InstanceConfiguration
     */
    protected null|InstanceConfiguration $instance = null;
    /**
     * @var null|LoggerConfiguration
     */
    protected null|LoggerConfiguration $logger = null;
    /**
     * @var null|CacheConfiguration
     */
    protected null|CacheConfiguration $cache = null;
    /**
     * @var null|DialectsConfiguration
     */
    protected null|DialectsConfiguration $dialects = null;
    /**
     * @var null|OntologiesConfiguration
     */
    protected null|OntologiesConfiguration $ontologies = null;

    /**
     * Dispatch configuration parameters
     *
     * @throws \Exception
     */
    public function dispatchParameters(array $params): void
    {
        // Create default configuration for each component
        foreach (self::$availableConfigs as $config) {
            if (isset($params[$config]) && !is_array($params[$config])) {
                throw new Exception(sprintf("Configuration value for '%s' must be an array", $config),);
            }

            if (null === $this->$config) {
                $handler = sprintf(self::CONFIG_NS_PATTERN, ucfirst($config));

                $this->$config = new $handler($params[$config] ?? []);
            }

            // Clean params
            unset($params[$config]);
        }

        // Check if some parameters have been ignored.
        if (0 < count($params)) {
            throw new Exception(
                sprintf(
                    "Following configuration parameters have been ignored:\n%s",
                    json_encode($params, JSON_PRETTY_PRINT),
                ),
            );
        }
    }

    /**
     * Get a configuration dedicated handler
     *
     * @param string $parameter
     *
     * @throws Exception
     * @return CacheConfiguration|OntologiesConfiguration|InstanceConfiguration|HttpConfiguration|LoggerConfiguration|string|int|float|array|bool|DialectsConfiguration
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

        throw new Exception(sprintf("Configuration handler '%s' does not exist", $xpt[0]));
    }
}
