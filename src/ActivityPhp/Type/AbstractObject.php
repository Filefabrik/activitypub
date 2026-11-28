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

/**
 * \ActivityPhp\Type\ObjectAbstract is an abstract class for all
 * Activity Streams Core Types.
 *
 * @see https://www.w3.org/TR/activitystreams-core/#model
 */
abstract class AbstractObject
{
    /**
     * Keep all properties values that have been set
     *
     * @var array
     */
    private array $_props = [];

    /**
     * @param string $property
     * @param bool   $strict
     *
     * @throws \ActivityPhp\Exceptions\ValueExceptionActivityPub
     * @return bool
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
        if (property_exists($this, $name)) {
            if (!array_key_exists($name, $this->_props)) {
                $this->_props[$name] = $this->$name;
            }

            return true;
        }

        if (\array_key_exists($name, $this->_props)) {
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
                    $this->get('type'),
                    static::class,
                    implode(', ', $allowed),
                ),
            );
        }

        return false;
    }

    /**
     * Get a list of all properties names
     *
     * @return array
     */
    public function getProperties(): array
    {
        return array_values(
            array_unique(
                array_merge(
                    array_keys($this->_props),
                    array_keys(
                        array_diff_key(
                            get_object_vars($this),
                            ['_props' => '1'],
                        ),
                    ),
                ),
            ),
        );
    }

    /**
     * Standard getter method
     *
     * @param string $name
     *
     * @throws \ActivityPhp\Exceptions\ValueExceptionActivityPub
     * @return mixed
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
     * Simply object Property not null
     *
     * @param string $property
     *
     * @throws \ActivityPhp\Exceptions\ValueExceptionActivityPub
     * @return bool if not null returns true
     */
    public function notNull(string $property): bool
    {
        return null !== $this->get($property);
    }

    /**
     * Get a JSON
     *
     * @param int|null $options PHP JSON options
     *
     * @return string
     */
    public function toJson(?int $options = null): string
    {
        return json_encode(
            $this->toArray(),
            intval($options),
        );
    }

    /**
     * Get a list of all properties and their values
     * as an associative array.
     * Null values are not returned.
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
            if ($this->$key instanceof self) {
                $stack[$key] = $this->$key->toArray();
            } elseif (!is_array($this->$key)) {
                $stack[$key] = $this->$key;
            } elseif (is_array($this->$key)) {
                if (is_int(key($this->$key))) {
                    $stack[$key] = array_map(
                        static function ($value) {
                            return $value instanceof self
                                ? $value->toArray()
                                : $value;
                        },
                        $this->$key,
                    );
                } else {
                    $stack[$key] = $this->$key;
                }
            }
        }

        // _props
        foreach ($this->_props as $key => $value) {
            if (is_null($value)) {
                continue;
            }

            if ($value instanceof self) {
                $stack[$key] = $value->toArray();
            } elseif (!is_array($value)) {
                $stack[$key] = $value;
            } elseif (is_array($value)) {
                if (is_int(key($value))) {
                    $stack[$key] = array_map(
                        static function ($value) {
                            return $value instanceof self
                                ? $value->toArray()
                                : $value;
                        },
                        $value,
                    );
                } else {
                    $stack[$key] = $value;
                }
            }
        }

        return $stack;
    }

    private function iterateNativeProperties(array $stack, $key): array
    {
        if ($this->$key instanceof self) {
            $stack[$key] = $this->$key->toArray();
        } elseif (!is_array($this->$key)) {
            $stack[$key] = $this->$key;
        } elseif (is_array($this->$key)) {
            if (is_int(key($this->$key))) {
                $stack[$key] = array_map(
                    static function ($value) {
                        return $value instanceof self
                            ? $value->toArray()
                            : $value;
                    },
                    $this->$key,
                );
            } else {
                $stack[$key] = $this->$key;
            }
        }
        return $stack;
    }

    private function iterateProps(array $stack, $key, $value)
    {
        if ($value instanceof self) {
            $stack[$key] = $value->toArray();
        } elseif (!is_array($value)) {
            $stack[$key] = $value;
        } elseif (is_array($value)) {
            if (is_int(key($value))) {
                $stack[$key] = array_map(
                    static function ($value) {
                        return $value instanceof self
                            ? $value->toArray()
                            : $value;
                    },
                    $value,
                );
            } else {
                $stack[$key] = $value;
            }
        }
        return $stack;
    }

    /**
     * Remove some parameters if not need
     *
     * @param ...$without
     *
     * @return array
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
     * @return self A new instance of this object
     */
    public function copy(): self
    {
        return Type::create(
            $this->type,
            $this->toArray(),
        );
    }

    /**
     * Extend current type properties
     *
     * @param string $property
     * @param mixed  $default
     *
     * @throws \ActivityPhp\Exceptions\ValueExceptionActivityPub
     */
    public function extend(string $property, mixed $default = null): void
    {
        if ($this->has($property)) {
            return;
        }

        if (!\array_key_exists($property, $this->_props)) {
            $this->_props[$property] = $default;
        }
    }

    /**
     * Magical isset method
     */
    public function __isset(string $name): bool
    {
        return property_exists($this, $name) || \array_key_exists($name, $this->_props);
    }

    /**
     * Magical getter method
     *
     * @throws \ActivityPhp\Exceptions\ValueExceptionActivityPub
     * @throws \ActivityPhp\Exceptions\ValueExceptionActivityPub
     * @return mixed
     */
    public function __get(string $name)
    {
        return $this->get($name);
    }

    /**
     * Magical setter method
     *
     * @param string $name
     * @param mixed  $value
     *
     * @throws \ActivityPhp\Exceptions\ValueExceptionActivityPub
     * @throws \ActivityPhp\Exceptions\ValueExceptionActivityPub
     */
    public function __set(string $name, mixed $value): void
    {
        $this->set($name, $value);
    }

    /**
     * Standard setter method
     * - Perform content validation if a validator exists
     *
     * @param string $name
     * @param mixed  $value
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
            $this->_props[$name] = $this->transform($value);
            // Undefined property but we are in 'include' mode
        } elseif ('include' === Config::get('undefined_properties')) {
            $this->_props[$name] = $this->transform($value);
        }

        return $this;
    }

    /**
     * Affect a value to a property or an extended property
     *
     * @param mixed $value
     *
     * @throws \ActivityPhp\Exceptions\ValueExceptionActivityPub
     * @return mixed
     */
    private function transform(mixed $value): mixed
    {
        // Deep typing
        if (is_array($value)) {
            if (isset($value['type'])) {
                return Type::create($value);
            } elseif (is_int(key($value))) {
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
     * Overloading methods
     *
     * @throws \ActivityPhp\Exceptions\ValueExceptionActivityPub
     * @throws \ActivityPhp\Exceptions\ValueExceptionActivityPub
     * @return mixed
     */
    public function __call(string $name, ?array $arguments = [])
    {
        // Getters
        if (str_starts_with($name, 'get')) {
            $attr = lcfirst(substr($name, 3));

            return $this->get($attr);
        }

        // Setters
        if (str_starts_with($name, 'set')) {
            if (count($arguments) === 1) {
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
