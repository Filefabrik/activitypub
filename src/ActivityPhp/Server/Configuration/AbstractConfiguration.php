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

namespace ActivityPhp\Server\Configuration;

use ActivityPhp\Exceptions\ConfigurationException;

/**
 * Abstract methods for configurations classes
 */
abstract class AbstractConfiguration
{
    /**
     * Dispatch configuration parameters
     *
     * @throws \ActivityPhp\Exceptions\ConfigurationException
     */
    public function __construct(array $params = [])
    {
        $this->setArray($params);
    }

    /**
     * Set configuration values by array
     *
     * @param array<string|mixed,mixed> $settings
     *
     * @throws \ActivityPhp\Exceptions\ConfigurationException
     */
    public function setArray(array $settings): void
    {
        foreach ($settings as $key => $value) {
            if (!is_string($key)) {
                throw new ConfigurationException(
                    'Configuration key must be a string',
                );
            }
            $this->set($key, $value);
        }
    }

    /**
     * @throws \ActivityPhp\Exceptions\ConfigurationException
     */
    public function set(string $key, mixed $value): static
    {
        // @todo Should be validated within there setters
        $this->propertyExists($key)->{$key} = $value;

        return $this;
    }

    /**
     * @throws \ActivityPhp\Exceptions\ConfigurationException
     */
    private function propertyExists(string $key): static
    {
        // todo, wrong because checks class var with isset
        if (property_exists($this, $key)) {
            return $this;
        }
        throw new ConfigurationException(
            sprintf("'%s' parameter does not exist in configuration Class %s", $key, static::class),
        );
    }

    /**
     * Get a config value
     *
     * @throws \ActivityPhp\Exceptions\ConfigurationException
     * @return mixed                                          A configuration value
     */
    public function get(string $key): mixed
    {
        return $this->propertyExists($key)->{$key};
    }

}
