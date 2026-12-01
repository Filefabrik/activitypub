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

namespace ActivityPhp\Type;

use ActivityPhp\Exceptions\ValueExceptionActivityPub;

/**
 * \ActivityPhp\Type\TypeConfiguration is an abstract class for types configuration.
 * todo make Factory or something to handle different architectures
 */
abstract class TypeConfiguration
{
    /**
     * Defaults
     *
     * @var array<string,string>
     */
    protected static array $configs = [
        // Which behavior for undefined properties
        'undefined_properties' => 'strict',
    ];

    /**
     * Allowed configs
     * When a key is defined here, the property must be in defined values
     *
     */
    protected static array $allowed = [
        'undefined_properties' => [
            'strict',    // Throw an exception when a property is not defined
            'ignore',    // Ignore key and value
            'include',   // Set key and value
        ],
    ];

    public static function setIgnore(): void
    {
        /* @noinspection PhpUnhandledExceptionInspection */
        self::set('undefined_properties', 'ignore');
    }

    /**
     * Set a custom configuration.
     *
     * @param mixed $value .
     *
     * @throws \ActivityPhp\Exceptions\ValueExceptionActivityPub if $value is not allowed
     */
    public static function set(string $name, mixed $value): void
    {
        if (isset(self::$allowed[$name]) && !in_array($value, self::$allowed[$name], true)) {
            throw new ValueExceptionActivityPub(
                sprintf(
                    'Configuration "%s" does not accept %s. Allowed: "%s"',
                    $name,
                    $value,
                    implode(', ', self::$allowed[$name]),
                ),
            );
        }

        self::$configs[$name] = $value;
    }

    public static function setStrict(): void
    {
        /* @noinspection PhpUnhandledExceptionInspection */
        self::set('undefined_properties', 'strict');
    }

    public static function setInclude(): void
    {
        /* @noinspection PhpUnhandledExceptionInspection */
        self::set('undefined_properties', 'strict');
    }

    public static function isStrict(): bool
    {
        return 'strict' === self::get('undefined_properties');
    }

    /**
     * Get a type configuration.
     *
     *
     */
    public static function get(string $name): ?string
    {
        return self::$configs[$name] ?? null;
    }
}
