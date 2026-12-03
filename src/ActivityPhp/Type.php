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

use ActivityPhp\Exceptions\ValueExceptionActivityPub;
use ActivityPhp\Type\Core\Interfaces\AbstractObjectInterface;
use ActivityPhp\Type\Core\Interfaces\ActivityInterface;
use ActivityPhp\Type\Core\Interfaces\ActorInterface;
use ActivityPhp\Type\Core\Interfaces\LinkInterface;
use ActivityPhp\Type\Core\Interfaces\OrderedCollectionInterface;
use ActivityPhp\Type\Dialect;
use ActivityPhp\Type\TypeResolver;
use ActivityPhp\Type\Validator;
use JsonException;

/**
 * \ActivityPhp\Type is a Factory for ActivityStreams 2.0 types.
 *
 * It provides shortcuts methods for type instantiation and more.
 *
 * @see https://www.w3.org/TR/activitystreams-vocabulary/#types
 * @see https://www.w3.org/TR/activitystreams-vocabulary/#activity-types
 * @see https://www.w3.org/TR/activitystreams-vocabulary/#actor-types
 * @see https://www.w3.org/TR/activitystreams-vocabulary/#object-types
 */
abstract class Type
{
    /**
     * Create an activitystream type from a JSON string
     *
     * @throws \ActivityPhp\Exceptions\ValueExceptionActivityPub
     */
    public static function fromJson(string $json): AbstractObjectInterface|ActivityInterface
    {
        try {
            $data = json_decode($json, true, 512, JSON_THROW_ON_ERROR);
        } catch (JsonException) {
            throw new ValueExceptionActivityPub(
                sprintf(
                    "An error occurred during the JSON decoding.\n '%s'",
                    $json,
                ),
            );
        }

        if (JSON_ERROR_NONE === json_last_error()) {
            return self::create($data);
        }
        // todo check never occurs
        throw new ValueExceptionActivityPub(
            sprintf(
                "An error occurred during the JSON decoding.\n '%s'",
                $json,
            ),
        );
    }

    /**
     * Factory method to create type instance and set attributes values
     *
     * To see which default types are defined and their attributes:
     *
     * @note: Whenn using array as type then the attributes will be ignored
     * @see https://www.w3.org/TR/activitystreams-vocabulary/#types
     * @see https://www.w3.org/TR/activitystreams-vocabulary/#activity-types
     * @see https://www.w3.org/TR/activitystreams-vocabulary/#actor-types
     * @see https://www.w3.org/TR/activitystreams-vocabulary/#object-types
     *
     * @param string|array<string,mixed>  $type
     * @param array{}|array<string,mixed> $attributes
     *
     * @throws \ActivityPhp\Exceptions\ValueExceptionActivityPub
     */
    public static function create(
        string|array $type,
        array $attributes = [],
    ): AbstractObjectInterface|ActivityInterface|ActorInterface|LinkInterface {
        if (is_array($type)) {
            return self::createFromArray($type);
        }

        return self::creator($type, $attributes);
    }

    /**
     * Concrete create from an array
     *
     * @throws \ActivityPhp\Exceptions\ValueExceptionActivityPub
     */
    public static function createFromArray(
        array $payload,
    ): AbstractObjectInterface|ActivityInterface|ActorInterface|LinkInterface|OrderedCollectionInterface {
        // todo check value
        if (array_key_exists('type', $payload) && is_string($payload['type']) && '' !== $payload['type']) {
            $attributes = $payload;
        } else {
            throw new ValueExceptionActivityPub("Type parameter must have a 'type' key");
        }
        $useType = $payload['type'];

        return self::creator($useType, $attributes);
    }

    /**
     * @param array<string|array>|array{} $attributes
     *
     * @throws \ActivityPhp\Exceptions\ValueExceptionActivityPub
     */
    private static function creator(
        string $type,
        array $attributes = [],
    ): AbstractObjectInterface|ActivityInterface|ActorInterface|LinkInterface|OrderedCollectionInterface {
        try {
            $class = TypeResolver::getClass($type);
        } catch (ValueExceptionActivityPub $exception) {
            throw ValueExceptionActivityPub::jsonMessage($attributes, $exception);
        }
        // constructs the class without arguments because in the types are no __constructors
        if (is_string($class)) {
            $class = new $class();
        }

        self::extend($class);

        foreach ($attributes as $name => $value) {
            $class->set($name, $value);
        }

        return $class;
    }

    /**
     * ActivityPub real world applications not only implements the basic
     * vocabulary.
     * They extend basic protocol with custom properties.
     * These extensions are called dialects.
     *
     * This method dynamically overloads local types with
     * dialect custom properties.
     *
     * @throws \ActivityPhp\Exceptions\ValueExceptionActivityPub
     */
    private static function extend(AbstractObjectInterface $type): void
    {
        // @todo should call Dialect stack to see if there are any
        // properties to overloads $type with
        Dialect::extend($type);
    }

    /**
     * @throws \ActivityPhp\Exceptions\ValueExceptionActivityPub
     */
    public static function createOrderedCollection(array $payload): OrderedCollectionInterface
    {
        $typeObject = self::createFromArray($payload);

        return $typeObject instanceof OrderedCollectionInterface ? $typeObject :
            throw new ValueExceptionActivityPub('Ordered collection must have an OrderedCollectionInterface');
    }

    /**
     * Concrete Create an Activity
     *
     * @throws \ActivityPhp\Exceptions\ValueExceptionActivityPub
     */
    public static function createActivity(string $name, array $attributes = []): ActivityInterface
    {
        $typeObject = self::create($name, $attributes);

        return $typeObject instanceof ActivityInterface ? $typeObject :
            throw new ValueExceptionActivityPub('Activity must have an ActivityInterface ');
    }

    /**
     * Concrete crate an Actor
     *
     * @throws \ActivityPhp\Exceptions\ValueExceptionActivityPub
     */
    public static function createActor(string $name, array $attributes = []): ActorInterface
    {
        $typeObject = self::create($name, $attributes);

        return $typeObject instanceof ActorInterface ? $typeObject :
            throw new ValueExceptionActivityPub('Actor must have an ActorInterface');
    }

    /**
     * Add a custom validator for an attribute.
     * It checks that it implements Validator\Interface
     *
     * @param string $name  An attribute name to validate.
     * @param string $class A validator class name
     *
     * @throws \ActivityPhp\Exceptions\ValueExceptionActivityPub
     */
    public static function addValidator(string $name, string $class): void
    {
        Validator::add($name, $class);
    }

    /**
     * Add a custom type definition
     * It overrides defined types
     *
     * @param string $name  A short name.
     * @param string $class Fully qualified class name
     *
     * @throws \ActivityPhp\Exceptions\ValueExceptionActivityPub
     */
    public static function add(string $name, string $class): void
    {
        TypeResolver::addCustomType($name, $class);
    }
}
