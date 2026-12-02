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

use ActivityPhp\Exceptions\ArchitectureException;
use ActivityPhp\Exceptions\ValueExceptionActivityPub;
use ActivityPhp\Type;
use ActivityPhp\Type\Core\Interfaces\AbstractObjectInterface;
use ActivityPhp\Utils\JsonDecode;
use DateInterval;
use DateTime;
use Exception;
use JsonException;

/**
 * \ActivityPhp\Type\Util is an abstract class for
 * supporting validators checks & transformations.
 */
abstract class Util
{
    /**
     * Allowed units
     *
     * @var array<string>
     */
    protected static array $units            = [
        'cm',
        'feet',
        'inches',
        'km',
        'm',
        'miles',
    ];
    private static string  $dateTimePattern  = '/^(\d{4})-(\d{2})-(\d{2})T(\d{2}):(\d{2}):(\d{2})(.*)$/';
    private static string  $mediaTypePattern = '#^(([\w]+[\w\-]+[\w+])/(([\w]+[\w\-\.\+]+[\w]+)|(\*));?)+$#';

    /**
     * Transform an array into an ActivityStreams type
     *
     * @throws \ActivityPhp\Exceptions\ValueExceptionActivityPub
     * @return array|AbstractObjectInterface                     An ActivityStreams type or given array if type key is not defined.
     */
    public static function arrayToType(array $item): AbstractObjectInterface|array
    {
        // Maybe an array representing an AS object
        // It must have a type key
        if (isset($item['type'])) {
            return Type::create($item['type'], $item);
        }

        return $item;
    }

    /**
     * Make an AbstractObjectInterface if need
     *
     * @throws \ActivityPhp\Exceptions\ValueExceptionActivityPub
     */
    public static function toAbstractObject(array|AbstractObjectInterface $item): AbstractObjectInterface
    {
        if ($item instanceof AbstractObjectInterface) {
            return $item;
        }

        return self::arrayToTypeStrict($item);
    }

    /**
     * @throws \ActivityPhp\Exceptions\ValueExceptionActivityPub
     */
    public static function arrayToTypeStrict(array $item): AbstractObjectInterface
    {
        // Maybe an array representing an AS object
        // It must have a type key
        if (isset($item['type'])) {
            return Type::create($item['type'], $item);
        }
        // todo show array datas
        throw new ValueExceptionActivityPub('Can not Create Type from Array');
    }

    /**
     * Validate an OStatus tag string
     *
     */
    public static function validateOstatusTag(mixed $value): bool
    {
        return is_string($value)
            && strlen($value) < 262144
            && preg_match(
                '#^tag:([\w\-\.]+),([\d]{4}-[\d]{2}-[\d]{2}):([\w])+Id=([\d]+):objectType=([\w]+)#iu',
                $value,
            );
    }

    /**
     * Validate a rel attribute value.
     *
     * @see https://tools.ietf.org/html/rfc5988
     *
     */
    public static function validateRel(mixed $value): bool
    {
        return is_string($value) && preg_match("/^[^\s\r\n\,]+\z/i", $value);
    }

    /**
     * Validate a none-negative integer.
     *
     * @param mixed $value expect int
     *
     */
    public static function validateNonNegativeInteger(mixed $value): bool
    {
        return is_int($value) && $value >= 0;
    }

    /**
     * Validate a non-negative number.
     *
     * @param mixed $value expect int|float
     */
    public static function validateNonNegativeNumber(mixed $value): bool
    {
        return is_numeric($value) && $value >= 0;
    }

    /**
     * Validate units format.
     *
     * @param mixed $value expect string
     */
    public static function validateUnits(mixed $value): bool
    {
        return is_string($value) && ((in_array($value, self::$units) || self::validateUrl($value)));
    }

    /**
     * Validate an URL
     *
     */
    public static function validateUrl($value): bool
    {
        return is_string($value)
            && false !== filter_var($value, FILTER_VALIDATE_URL)
            && in_array(
                parse_url($value, PHP_URL_SCHEME),
                ['http', 'https', 'magnet', 'wss'],
            );
    }

    /**
     * Validate an Object type
     *
     * @param object $item expect object
     *
     * @throws \ActivityPhp\Exceptions\ValueExceptionActivityPub
     */
    public static function validateObject(object $item): bool
    {
        return self::hasProperties($item, ['type'])
            && is_string($item->type)
            && 'Object' === $item->type;
    }

    /**
     * Checks that all properties exist for a stdClass
     *
     * @param object|array<string> $item
     * @param bool                 $strict If true throws an \Exception,
     *                                     otherwise returns false
     *
     * @throws ValueExceptionActivityPub if a property is not set
     */
    public static function hasProperties(
        object|array $item,
        array $properties,
        bool $strict = false,
    ): bool {
        /// object prob
        return array_all($properties, fn ($property) => self::propertyInArrayOrObject($item, $property, $strict));
    }

    /**
     * @param object|array<string> $item
     *
     * @throws \ActivityPhp\Exceptions\ValueExceptionActivityPub
     */
    private static function propertyInArrayOrObject(array|object $item, string $property, bool $strict): bool
    {
        if (is_object($item)) {
            $flag = self::isObjectProperty($item, $property, $strict);
        } else {
            $flag = self::isArrayProperty($item, $property, $strict);
        }

        return $flag;
    }

    /**
     * @throws \ActivityPhp\Exceptions\ValueExceptionActivityPub
     */
    private static function isObjectProperty(object $item, string $property, bool $strict): bool
    {
        if (property_exists($item, $property)) {
            return true;
        }

        if ($strict) {
            throw new ValueExceptionActivityPub(
                sprintf(
                    'Attribute "%s" MUST be set for item: %s',
                    $property,
                    print_r($item, true),
                ),
            );
        }

        return false;
    }

    /**
     * @param string[] $item
     *
     * @throws \ActivityPhp\Exceptions\ValueExceptionActivityPub
     */
    private static function isArrayProperty(array $item, string $property, bool $strict = false): bool
    {
        if (array_key_exists($property, $item)) {
            return true;
        }
        if ($strict) {
            throw new ValueExceptionActivityPub(
                sprintf(
                    'Attribute "%s" MUST be set for item: %s',
                    $property,
                    print_r($item, true),
                ),
            );
        }

        return false;
    }

    /**
     * Decode a JSON string
     *
     * @throws ValueExceptionActivityPub if JSON decoding process has failed
     * @throws JsonException
     */
    public static function decodeJson(string $value): array
    {
        $json = JsonDecode::toArray($value);

        if (JSON_ERROR_NONE !== json_last_error()) {
            throw new ValueExceptionActivityPub(
                'JSON decoding failed for string: '.$value,
            );
        }

        return $json;
    }

    /**
     * Validate a reference with a Link or an Object with an URL
     *
     * @throws Exception
     */
    public static function isLinkOrUrlObject(object $item): bool
    {
        self::hasProperties($item, ['type'], true);

        // Validate Link type
        if ('Link' === $item->type) {
            return self::validateLink($item);
        }

        // Validate Object type
        self::hasProperties($item, ['url'], true);

        return self::validateUrl($item->url);
    }

    /**
     * Validate a reference as Link
     *
     *
     * @throws \ActivityPhp\Exceptions\ValueExceptionActivityPub
     */
    public static function validateLink(mixed $item): bool
    {
        if (is_array($item)) {
            $item = (object)$item;
        }

        if (!is_object($item)) {
            return false;
        }

        self::hasProperties($item, ['type'], true);

        // Validate Link type
        if ('Link' !== $item->type) {
            return false;
        }

        // Validate Object type
        self::hasProperties($item, ['href'], true);

        return self::validateUrl($item->href)
            || self::validateMagnet($item->href);
    }

    /**
     * Validate a magnet link
     *
     * @see  https://en.wikipedia.org/wiki/Magnet_URI_scheme
     *
     * @todo Make a better validation as xs is not the only parameter
     */
    public static function validateMagnet($value): bool
    {
        return is_string($value)
            && strlen($value) < 262144
            && preg_match(
                '#^magnet:\?xs=(https?)://.*$#iu',
                urldecode($value),
            );
    }

    /**
     * Validate a datetime
     */
    public static function validateDatetime($value): bool
    {
        if (!is_string($value) || !preg_match(self::$dateTimePattern, $value)) {
            return false;
        }

        try {
            new DateTime($value);

            return true;
        } catch (Exception) {
            return false;
        }
    }

    /**
     * Throws if something evil
     *
     * @throws \ActivityPhp\Exceptions\ArchitectureException
     */
    public static function subclassOfStrict(AbstractObjectInterface $container, array|string $classes): true
    {
        $classes = (array)$classes;

        if (self::isSubclassOf($container, $classes)) {
            return true;
        }

        throw new ArchitectureException(
            sprintf(
                'Class "%s" MUST be a subclass of "%s"',
                get_class($container),
                implode(', ', $classes),
            ),
        );
    }

    /**
     * Only bool
     *
     * @param class-string[] $classes
     *
     */
    private static function isSubclassOf(AbstractObjectInterface $container, array $classes): bool
    {
        return array_any($classes, fn ($class) => self::isSameClass($container, $class)
            || self::isSubClass($container, $class)
            || self::isClassImplements($container, $class));
    }

    private static function isSameClass(AbstractObjectInterface $container, string $class): bool
    {
        return get_class($container) === $class;
    }

    private static function isSubClass(AbstractObjectInterface $container, string $class): bool
    {
        return is_subclass_of($container, $class);
    }

    private static function isClassImplements(AbstractObjectInterface $container, string $class): bool
    {
        if (class_exists($class) && ($impl = class_implements($class))) {
            return in_array($container, $impl, true);
        }

        return false;
    }

    /**
     * Check that container class is a subclass of a given class
     *
     * @param bool $strict If true, throws an exception
     *
     * @throws \ActivityPhp\Exceptions\ArchitectureException
     */
    public static function subclassOf(
        object $container,
        array|string $classes,
        bool $strict = false,
    ): bool {
        if (!$container instanceof AbstractObjectInterface) {
            throw new ArchitectureException(
                sprintf(
                    'Container "%s" MUST be a subclass of "AbstractObjectInterface"',
                    get_class($container),
                ),
            );
        }

        $classes = (array)$classes;

        if (self::isSubclassOf($container, $classes)) {
            return true;
        }
        if ($strict) {
            throw new ArchitectureException(
                sprintf(
                    'Class "%s" MUST be a subclass of "%s"',
                    get_class($container),
                    implode(', ', $classes),
                ),
            );
        }

        return false;
    }

    /**
     * Checks that a numeric value is part of a range.
     * If a minimal value is null, value has to be inferior to max value
     * If a maximum value is null, value has to be superior to min value
     *
     */
    public static function between($value, $min, $max): bool
    {
        if (!is_numeric($value)) {
            return false;
        }

        return match (true) {
            null === $min && null === $max => false,
            null === $min                  => $value <= $max,
            null === $max                  => $value >= $min,
            default                        => $value >= $min
                && $value <= $max,
        };
    }

    /**
     * Check that a given string is a valid XML Schema xsd:duration
     *
     * @param string $duration
     * @param bool   $strict If true, throws an exception
     *
     * @throws \ActivityPhp\Exceptions\ValueExceptionActivityPub
     */
    public static function isDuration($duration, bool $strict = false): bool
    {
        try {
            new DateInterval($duration);

            return true;
        } catch (Exception $e) {
            if ($strict) {
                throw new ValueExceptionActivityPub(
                    sprintf(
                        'Duration "%s" MUST respect xsd:duration',
                        $duration,
                    ),
                );
            }
        }

        return false;
    }

    /**
     * Checks that it's an object type
     *
     * @param object $item expect object
     *
     * @return bool
     */
    public static function isObjectType(mixed $item): bool
    {
        return TypeResolver::isScope($item);
    }

    /**
     * Checks that it's an actor type
     *
     * @param object $item
     *
     * @return bool
     */
    public static function isActorType(mixed $item): bool
    {
        return TypeResolver::isScope($item, 'actor');
    }

    /**
     * Validate an object type with type attribute
     *
     * @param string $type An expected type
     */
    public static function isType(mixed $item, string $type): bool
    {
        // Validate that container is a certain type
        if (!is_object($item)) {
            return false;
        }

        return property_exists($item, 'type')
            && is_string($item->type)
            && $item->type === $type;
    }

    /**
     * Validate a BCP 47 language value
     *
     * @param mixed $value expect string string
     */
    public static function validateBcp47(mixed $value): bool
    {
        return is_string($value)
            && preg_match(
                '/^(((en-GB-oed|i-ami|i-bnn|i-default|i-enochian|i-hak|i-klingon|i-lux|i-mingo|i-navajo|i-pwn|i-tao|i-tay|i-tsu|sgn-BE-FR|sgn-BE-NL|sgn-CH-DE)|(art-lojban|cel-gaulish|no-bok|no-nyn|zh-guoyu|zh-hakka|zh-min|zh-min-nan|zh-xiang))|((([A-Za-z]{2,3}(-([A-Za-z]{3}(-[A-Za-z]{3}){0,2}))?)|[A-Za-z]{4}|[A-Za-z]{5,8})(-([A-Za-z]{4}))?(-([A-Za-z]{2}|[0-9]{3}))?(-([A-Za-z0-9]{5,8}|[0-9][A-Za-z0-9]{3}))*(-([0-9A-WY-Za-wy-z](-[A-Za-z0-9]{2,8})+))*(-(x(-[A-Za-z0-9]{1,8})+))?)|(x(-[A-Za-z0-9]{1,8})+))$/',
                $value,
            );
    }

    /**
     * Validate a plain text value
     *
     * @param mixed $value string
     */
    public static function validatePlainText(mixed $value): bool
    {
        return is_string($value) && 1 === preg_match('/^([^<]+)$/', $value);
    }

    /**
     * Validate mediaType format
     *
     * @param string $value
     */
    public static function validateMediaType(mixed $value): bool
    {
        return is_string($value) && 1 === preg_match(self::$mediaTypePattern, $value);
    }

    /**
     * Validate a CollectionPage type
     *
     * @throws \ActivityPhp\Exceptions\ValueExceptionActivityPub
     */
    public static function validateCollectionPage(mixed $item): bool
    {
        // Must be a Collection
        if (!self::validateCollection($item)) {
            return false;
        }

        self::hasProperties(
            $item,
            ['partOf'/*, 'next', 'prev'*/],
            true,
        );

        return true;
    }

    /**
     * Validate a Collection type
     *
     * @throws \ActivityPhp\Exceptions\ValueExceptionActivityPub
     */
    public static function validateCollection(mixed $item): bool
    {
        if (is_scalar($item)) {
            return false;
        }

        if (!is_object($item)) {
            $item = (object)$item;
        }

        self::hasProperties(
            $item,
            [/*totalItems', 'current', 'first', 'last', */ 'items'],
            true,
        );

        return true;
    }
}
