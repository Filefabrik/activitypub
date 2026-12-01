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

use ActivityPhp\Contracts\HttpConfigurationInterface;
use ActivityPhp\Server;
use ActivityPhp\Version;
use Exception;

/**
 * Server HTTP configuration stack
 */
final class HttpConfiguration extends AbstractConfiguration implements HttpConfigurationInterface
{
    /**
     * @var float|int HTTP timeout for request
     */
    protected(set) int|float $timeout = 10.0;

    /**
     * @var null|string The User Agent.
     */
    protected(set) null|string $agent = null {
        /**
         * @throws \Exception
         */
        get => $this->agent ?? $this->getUserAgent();
    }

    /**
     * @var int Max number of retries
     */
    protected(set) int $retries = 2;

    /**
     * @var int Number of seconds to sleep before retrying
     */
    protected(set) int $sleep = 5;

    protected(set) array $requestOptions = [];

    /**
     * Dispatch configuration parameters
     *
     * @throws \ActivityPhp\Exceptions\ConfigurationException
     * @throws Exception
     */
    public function __construct(array $params = [])
    {
        parent::__construct($params);
    }

    /**
     * Prepare a default value for user agent
     *
     * @throws Exception
     */
    private function getUserAgent(): string
    {
        $scheme = Server::server()
                        ->config('instance.scheme')
        ;
        $host   = Server::server()
                        ->config('instance.host')
        ;
        $port   = (int)Server::server()
                             ->config('instance.port')
        ;

        if (443 === $port && 'https' === $scheme) {
            $port = 0;
        }

        if (80 === $port && 'http' === $scheme) {
            $port = 0;
        }

        $url = sprintf('%s://%s%s', $scheme, $host, 0 === $port ? '' : ":{$port}");

        // todo maybe version some statical
        return sprintf(
            '%s/%s (+%s)',
            Version::getRootNamespace(),
            Version::getVersion(),
            $url,
        );
    }
}
