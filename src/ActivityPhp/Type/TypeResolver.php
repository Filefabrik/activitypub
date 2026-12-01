<?php

declare (strict_types=1);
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
use ActivityPhp\Type\Core\Interfaces\AbstractObjectInterface;
use ActivityPhp\Type\Core\ObjectType;

/**
 * \ActivityPhp\Type\TypeResolver is an abstract class for
 * resolving class names called by their short names (AS types).
 * todo make Factory or something to handle different architectures
 */
abstract class TypeResolver
{
    /**
     * A list of core types
     * Todo make Enums or something
     *
     * @var string[]
     */
    protected static array $coreTypes = [
        'Activity',
        'Collection',
        'CollectionPage',
        'IntransitiveActivity',
        'Link',
        'ObjectType',
        'OrderedCollection',
        'OrderedCollectionPage',
        'Object',
    ];

    /**
     * A list of actor types
     *
     * @var string[]
     */
    protected static array $actorTypes = [
        'Application',
        'Group',
        'Organization',
        'Person',
        'Service',
    ];

    /**
     * A list of activity types
     *
     * @var string[]
     */
    protected static array $activityTypes = [
        'Accept',
        'Add',
        'Announce',
        'Arrive',
        'Block',
        'Create',
        'Delete',
        'Dislike',
        'Flag',
        'Follow',
        'Ignore',
        'Invite',
        'Join',
        'Leave',
        'Like',
        'Listen',
        'Move',
        'Offer',
        'Question',
        'Read',
        'Reject',
        'Remove',
        'TentativeAccept',
        'TentativeReject',
        'Travel',
        'Undo',
        'Update',
        'View',
    ];

    /**
     * A list of object types
     *
     * @var string[]
     */
    protected static array $objectTypes = [
        'Article',
        'Audio',
        'Document',
        'Event',
        'Image',
        'Mention',
        'Note',
        'Page',
        'Place',
        'Profile',
        'Relationship',
        'Tombstone',
        'Video',
    ];

    /**
     * A list of custom types
     *
     * @var string[]
     */
    protected static array $customTypes = [];

    /**
     * A list of dialect types
     *
     * @var string[]
     */
    protected static array $dialectTypes = [];

    /**
     * Add a custom type definition in the pool.
     *
     * @param string $name  A short name.
     * @param string $class Fully qualified class name.
     *
     * @throws ValueExceptionActivityPub if class does not exist
     */
    public static function addCustomType(string $name, string $class): void
    {
        if (!class_exists($class)) {
            throw new ValueExceptionActivityPub(
                sprintf(
                    'Class "%s" is not defined',
                    $class,
                ),
            );
        }

        self::$customTypes[$name] = $class;
    }

    /**
     * Get namespaced class for a given short type
     *
     * @throws \ActivityPhp\Exceptions\ValueExceptionActivityPub if a namespace was not found.
     * @return string|\ActivityPhp\Type\Core\Interfaces\AbstractObjectInterface                                 Related namespace
     */
    public static function getClass(string $type): AbstractObjectInterface|string
    {
        $type .= 'Object' === $type ? 'Type' : '';

        $returnObjectOrString = null;

        // in dialects
        // Custom dialect types
        if (in_array($type, self::$dialectTypes, true)) {
            $returnObjectOrString = new ObjectType()->set('type', $type);
        } // Custom classes by facades
        elseif (array_key_exists($type, self::$customTypes)) {
            $returnObjectOrString = self::$customTypes[$type];
        } elseif (null !== ($detectedNs = self::detectInNamespace($type))) {
            $returnObjectOrString = __NAMESPACE__.$detectedNs.'\\'.$type;
        } elseif ('strict' === TypeConfiguration::get('undefined_properties')) {
            throw new ValueExceptionActivityPub(
                sprintf("Undefined scope for type '%s'", $type),
            );
        }

        // Undefined types are defined on the fly
        return $returnObjectOrString ?? new ObjectType()->set('type', $type);
    }

    /**
     * @throws \ActivityPhp\Exceptions\ValueExceptionActivityPub
     * @return null|string                                       when string found it is in the known namespaces
     */
    private static function detectInNamespace(string $type): ?string
    {
        foreach (['inCoreNamespace', 'inActivityNamespace', 'inActorNamespace', 'inObjectNamespace'] as $namespace) {
            $result = self::handleInDetect($namespace, $type);
            if (null !== $result) {
                return $result;
            }
        }

        // not found
        return null;
    }

    /**
     * @throws \ActivityPhp\Exceptions\ValueExceptionActivityPub
     */
    private static function handleInDetect(string $method, string $type): ?string
    {
        return match ($method) {
            'inCoreNamespace'     => self::inCoreNamespace($type),
            'inActivityNamespace' => self::inActivityNamespace($type),
            'inActorNamespace'    => self::inActorNamespace($type),
            'inObjectNamespace'   => self::inObjectNamespace($type),
            default               => throw new ValueExceptionActivityPub(
                sprintf('Method "%s" not known for type "%s"', $method, $type),
            ),
        };
    }

    private static function inCoreNamespace(string $type): ?string
    {
        return in_array($type, self::$coreTypes, true) ? '\Core' : null;
    }

    private static function inActivityNamespace(string $type): ?string
    {
        return in_array($type, self::$activityTypes, true) ? '\Extended\Activity' : null;
    }

    private static function inActorNamespace(string $type): ?string
    {
        return in_array($type, self::$actorTypes, true) ? '\Extended\Actor' : null;
    }

    private static function inObjectNamespace(string $type): ?string
    {
        return in_array($type, self::$objectTypes, true) ? '\Extended\Object' : null;
    }

    /**
     * Validate an object pool type with type attribute
     *
     * @param string $poolname An expected pool name
     *
     */
    public static function isScope($item, string $poolname = 'all'): bool
    {
        if (
            !is_object($item)
            || !isset($item->type)
            || !is_string($item->type)
        ) {
            return false;
        }

        return match (strtolower($poolname)) {
            'all'   => self::exists($item->type),
            'actor' => in_array($item->type, self::$actorTypes),
            default => false,
        };
    }

    /**
     * Verify that a type exists
     */
    public static function exists(string $name): bool
    {
        return in_array(
            $name,
            array_merge(
                self::$coreTypes,
                self::$activityTypes,
                self::$actorTypes,
                self::$objectTypes,
                self::$dialectTypes,
            ),
            true,
        );
    }

    /**
     * Define a new dialect type
     *
     */
    public static function addDialectType(string $name): void
    {
        if (!self::exists($name)) {
            self::$dialectTypes[] = $name;
        }
    }

    /**
     * Remove a dialect type
     *
     */
    public static function removeDialectType(string $name): void
    {
        if (self::exists($name)) {
            foreach (self::$dialectTypes as $key => $value) {
                if ($name === $value) {
                    array_splice(self::$dialectTypes, $key, 1);

                    return;
                }
            }
        }
    }
}
