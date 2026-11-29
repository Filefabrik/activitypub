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

namespace ActivityPhp\Type\Validator;

use ActivityPhp\APObjectInterface;
use ActivityPhp\Type\Extended\AbstractActor;
use ActivityPhp\Type\Util;
use ActivityPhp\Type\Validator\Support\AbstractValidator;
use ActivityPhp\Type\ValidatorInterface;

/**
 * \ActivityPhp\Type\Validator\EndpointsValidator is a dedicated
 * validator for endpoints attribute.
 * todo with logger
 */
class EndpointsValidator implements ValidatorInterface
{
    /**
     * @var array<int,class-string<APObjectInterface>>
     */
    public static array $expectedClasses = [AbstractActor::class];

    /**
     * @var array|string[]
     */
    private static array $endpoints = [
        'proxyUrl',
        'oauthAuthorizationEndpoint',
        'oauthTokenEndpoint',
        'provideClientKey',
        'signClientKey',
        'sharedInbox',
    ];

    /**
     * Validate ENDPOINTS value
     *
     * @param mixed                          $value
     * @param \ActivityPhp\APObjectInterface $container
     *
     * @throws \ActivityPhp\Exceptions\ArchitectureException
     * @return bool
     */
    public function validate(mixed $value, APObjectInterface $container): bool
    {
        // expect string|array

        // Validate that container is an AbstractActor type
        AbstractValidator::isSubclass(self::class, $container);

        // A link to a JSON-LD document
        if (is_string($value) && Util::validateUrl($value)) {
            return true;
        }

        // A map
        return is_array($value) && $this->validateObject($value);
    }

    /**
     * Validate endpoints mapping
     *
     * @param array<string,string> $item
     *
     * @return bool
     */
    protected function validateObject(array $item): bool
    {
        // keys are valid, value are valid
        return array_all($item, fn ($value, $key) => false !== $this->validateEndpointItem($key, $value));
    }

    /**
     *
     * @param mixed $key
     * @param mixed $value
     *
     * @return bool
     */
    private function validateEndpointItem(mixed $key, mixed $value): bool
    {
        // todo log wrong allowed
        if (is_string($key) && is_string($value) && in_array($key, self::$endpoints, true)) {
            return Util::validateUrl($value);
        }

        // not found not allowed
        return false;
    }
}
