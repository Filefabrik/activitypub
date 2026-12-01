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

use ActivityPhp\Contracts\InstanceConfigurationInterface;
use ActivityPhp\Type\TypeConfiguration;
use Exception;

/**
 * Server instance configuration stack
 */
final class InstanceConfiguration extends AbstractConfiguration implements InstanceConfigurationInterface
{
    /**
     * @var string local HTTP hostname
     */
    protected string $host = 'localhost';

    /**
     *  local HTTP port or set to null|0 if not need
     */
    protected int|string|null $port = 443 {
        set => is_string($value) || is_int($value) ? (int)$value : null;
    }

    /**
     * @var bool Debug flag
     */
    protected bool $debug = false;

    /**
     * @var string local HTTP scheme
     */
    protected string $scheme = 'https';

    /**
     * @var string Types behavior when property are not defined
     *             - strict     (default) throw an exception
     *             - ignore     ignore property
     *             - include    set the property
     */
    protected string $types = 'strict';

    /**
     * @var string Default actor path
     */
    protected string $actorPath = '/@<handle>';

    /**
     * @var string Default activity path
     */
    protected string $activityPath = '/@<handle>/activities/<id>';

    /**
     * @var string Default note path
     */
    protected string $notePath = '/@<handle>/note/<id>';

    /**
     * Dispatch configuration parameters
     *
     * @throws Exception
     */
    public function __construct(array $params = [])
    {
        parent::__construct($params);

        TypeConfiguration::set('undefined_properties', $this->types);
    }
}
