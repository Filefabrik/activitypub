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
use ActivityPhp\Type;
use ActivityPhp\Type\TypeConfiguration as Config;
use JsonException;

use function array_key_exists;

/**
 * \ActivityPhp\Type\ObjectAbstract is an abstract class for all Activity Streams Core Types.
 * todo make _props as a separate class to prevent from overhead
 * todo this class should be the driver behind the deeper abstracted. The deeper classes only contains class vars they are used as structural
 *
 * @see https://www.w3.org/TR/activitystreams-core/#model
 */
abstract class AbstractObject implements Type\Core\Interfaces\AbstractObjectInterface
{

    /**
     * @var string todo validate type against Actor|Activity|Object|Link
     */
    abstract protected string $type {
        get;
        /**
         * @throws \ActivityPhp\Exceptions\ValueExceptionActivityPub
         */
        set => '' !== $value ? $this->type = $value : throw new ValueExceptionActivityPub('Type can not be empty.');
    }
    /**
     * Keep all properties values that have been set
     *
     * @var array<string,mixed>
     */
    private array $_props = [];

    /** @throws \ActivityPhp\Exceptions\ValueExceptionActivityPub
     */
    public function hasNotNull(string $property, bool $strict = true): bool
    {
        return $this->has($property, $strict) && $this->notNull($property);
    }

    /**
     * Checks that property exists
     *
     * @throws \ActivityPhp\Exceptions\ValueExceptionActivityPub
     */
    public function has(string $name, bool $strict = false): bool
    {
        if (property_exists($this, $name) && !array_key_exists($name, $this->_props)) {
            // todo check when "has" called that it is correctly
            $this->_props[$name] = $this->internalGet($name);
        }

        // always check the variable is set in props
        if (array_key_exists($name, $this->_props)) {
            return true;
        }

        if ($strict) {
            // Defined properties
            $allowed = Type::create($this->type)
                           ->getProperties()
            ;
            sort($allowed);

            throw new ValueExceptionActivityPub(
                sprintf(
                    'Property "%s" is not defined. Type="%s", '.
                    'Class="%s"'.PHP_EOL.'Allowed properties: %s',
                    $name,
                    $this->getType(),
                    static::class,
                    implode(', ', $allowed),
                ),
            );
        }

        return false;
    }

    protected function internalGet(string $name): mixed
    {
        // @phpstan-ignore-next-line
        return $this->{$name};
    }

    /**
     * Get a list of all properties names
     *
     * @return array<int,string> the property keys of the Type-Class
     * */
    public function getProperties(): array
    {
        return array_values(
            array_unique(
                array_merge(
                    $this->removeAsIsKeys(),
                    array_keys(
                        array_diff_key(
                            get_object_vars($this),
                            ['_props' => '1', 'asInAsOuts' => '1'],
                        ),
                    ),
                ),
            ),
        );
    }

    private function removeAsIsKeys(): array
    {
        $keys = [];
        foreach ($this->_props as $name => $prop) {
            if (str_starts_with('_', $name)) {
                continue;
            }
            $keys[] = $name;
        }

        return $keys;
    }

    /**
     * Simply object Property not null
     *
     * @throws \ActivityPhp\Exceptions\ValueExceptionActivityPub
     * @return bool                                              if not null returns true
     */
    public function notNull(string $property): bool
    {
        return null !== $this->get($property);
    }

    /**
     * Standard getter method
     *
     * @throws \ActivityPhp\Exceptions\ValueExceptionActivityPub
     */
    public function get(string $name): mixed
    {
        // Strict mode throws an exception when property is undefined
        if ('strict' === Config::get('undefined_properties')) {
            $this->has($name, true);
            // Non-strict mode returns null when property is not defined
        } elseif (!$this->has($name)) {
            return null;
        }

        return $this->_props[$name];
    }

    /**
     * Get a JSON
     *
     * @param int|null $options PHP JSON options
     *
     * @throws JsonException
     */
    public function toJson(?int $options = null): string
    {
        return json_encode($this->toArray(), JSON_THROW_ON_ERROR | (int)$options);
    }

    /**
     * Get a list of all properties and their values as an associative array.
     *
     * @return array<string,mixed> Null values are not returned.
     */
    public function toArray(): array
    {
        $keys = array_keys(
            array_filter(
                get_object_vars($this),
                static function ($value, $key): bool {
                    return null !== $value && '_props' !== $key;
                },
                ARRAY_FILTER_USE_BOTH,
            ),
        );

        $stack = [];

        // native properties
        foreach ($keys as $key) {
            if ('asInAsOuts' === $key) {
                continue;
            }
            $this->iterateProps($stack, $key, $this->internalGet($key));
        }

        // _props
        foreach ($this->_props as $key => $value) {
            if (str_starts_with($key, '_')) {
                $fK = substr($key, 1);
                $this->iterateProps($stack, $fK, $value);
            } else {
                $this->iterateProps($stack, $key, $value);
            }
        }

        return $stack;
    }

    /**
     * @param array<string,mixed> $stack
     */
    private function iterateProps(array &$stack, string $key, mixed $value): void
    {
        if (null !== $value) {
            if ($value instanceof self) {
                $stack[$key] = $value->toArray();
            } elseif (!is_array($value)) {
                $stack[$key] = $value;
            } elseif (is_int(key($value))) {
                $stack[$key] = self::arrayMapper($value);
            } elseif (1 < count($value)) {
                // todo make configurable that empty array keys will be get back
                $stack[$key] = $value;
            }
        }
    }

    /**
     * @param $value
     *
     * @return array|array[]
     */
    private static function arrayMapper($value): array
    {
        return array_map(
            static function ($value) {
                return $value instanceof self ? $value->toArray() : $value;
            },
            $value,
        );
    }

    /**
     * Remove some parameters if not need
     *
     * @since 0.9.1 filefabrik
     */
    public function toArrayWithout(...$without): array
    {
        $data = $this->toArray();

        foreach ($without as $item) {
            unset($data[$item]);
        }

        return $data;
    }

    /**
     * Get a copy of current object and return a new instance
     *
     * @throws \ActivityPhp\Exceptions\ValueExceptionActivityPub
     * @return \ActivityPhp\Type\Core\Interfaces\AbstractObjectInterface A new instance of this object
     */
    public function copy(): Core\Interfaces\AbstractObjectInterface
    {
        return Type::create(
            $this->type,
            $this->toArray(),
        );
    }

    /**
     * Extend current type properties
     *
     * @throws \ActivityPhp\Exceptions\ValueExceptionActivityPub
     */
    public function extend(string $property, mixed $default = null): void
    {
        if ($this->has($property)) {
            return;
        }

        if (!array_key_exists($property, $this->_props)) {
            $this->_props[$property] = $default;
        }
    }

    /**
     * Magical isset method
     */
    public function __isset(string $name): bool
    {
        return property_exists($this, $name) || array_key_exists($name, $this->_props);
    }

    /**
     * Magical getter method
     *
     * @throws \ActivityPhp\Exceptions\ValueExceptionActivityPub
     */
    public function __get(string $name): mixed
    {
        return $this->get($name);
    }

    /**
     * Magical setter method
     *
     * @throws \ActivityPhp\Exceptions\ValueExceptionActivityPub
     */
    public function __set(string $name, mixed $value): void
    {
        $this->set($name, $value);
    }

    /**
     * Standard setter method
     * - Perform content validation if a validator exists
     * todo: Notice, nothing will be set into the abstracted vars, all is set into the _props!!!!
     *
     * @throws \ActivityPhp\Exceptions\ValueExceptionActivityPub
     * @return $this
     */
    public function set(string $name, mixed $value): static
    {
        if ('@context' !== $name && 'strict' === Config::get('undefined_properties')) {
            $this->has($name, true);
        }

        // Validate given value
        if (!Validator::validate($name, $value, $this)) {
            $message = "Rejected value. Type='%s', Property='%s', value='%s'";
            throw new ValueExceptionActivityPub(
                sprintf(
                    $message,
                    static::class,
                    $name,
                    print_r($value, true),
                )
                .PHP_EOL,
            );
        }

        // @context has a special role
        if ('@context' === $name) {
            $this->_props[$name] = $value;
            // All modes and property defined
        } elseif ($this->has($name)) {
            if (array_key_exists($name, $this->getAsInAsOuts())) {
                // todo transform
                $this->_props['_'.$name] = $value;
            } else {
                $this->_props[$name] = $this->transform($value);
            }
            // Undefined property but we are in 'include' mode
        } elseif ('include' === Config::get('undefined_properties')) {
            $this->_props[$name] = $this->transform($value);
        }

        return $this;
    }

    /**
     * Affect a value to a property or an extended property
     *
     * @throws \ActivityPhp\Exceptions\ValueExceptionActivityPub
     */
    private function transform(mixed $value): mixed
    {
        // Deep typing
        if (is_array($value)) {
            if (isset($value['type'])) {
                return Type::create($value);
            }

            if (is_int(key($value))) {
                return array_map(
                    static function ($value) {
                        return is_array($value) && isset($value['type'])
                            ? Type::create($value)
                            : $value;
                    },
                    $value,
                );
                // Empty array, array that should not be cast as ActivityStreams types
            }

            return $value;
        }

        // Scalars
        return $value;
    }

    /**
     * Special Case Offer which is masking
     *
     *
     * @return mixed
     */
    public function getAsInAsOuts(): array
    {
        return property_exists($this, 'asInAsOuts') ? $this->asInAsOuts : [];
    }

    /**
     * Overloading methods
     *
     * @throws \ActivityPhp\Exceptions\ValueExceptionActivityPub
     */
    public function __call(string $name, ?array $arguments = null)
    {
        // Getters
        if (str_starts_with($name, 'get')) {
            $attr = lcfirst(substr($name, 3));

            return $this->get($attr);
        }

        // Setters
        if (str_starts_with($name, 'set')) {
            if (null !== $arguments && 1 === count($arguments)) {
                $attr = lcfirst(substr($name, 3));

                return $this->set($attr, $arguments[0]);
            }
            throw new ValueExceptionActivityPub(
                sprintf(
                    'Expected exactly one argument for method "%s()"',
                    $name,
                ),
            );
        }

        throw new ValueExceptionActivityPub(
            sprintf(
                'Method "%s" is not defined',
                $name,
            ),
        );
    }
}
