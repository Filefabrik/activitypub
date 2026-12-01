<?php

/*
 * This file is part of the ActivityPhp package.
 *
 * Copyright (c) landrok at github.com/landrok
 *
 * For the full copyright and license information, please see
 * <https://github.com/landrok/activitypub/blob/master/LICENSE>.
 */

namespace ActivityPhp\Server\Configuration;

use ActivityPhp\Contracts\OntologiesConfigurationInterface;
use ActivityPhp\Type\Ontology;
use Exception;

/**
 * Ontologies configuration stack
 */
final class OntologiesConfiguration extends AbstractConfiguration implements OntologiesConfigurationInterface
{
    /**
     * Dispatch configuration parameters
     *
     * @param array $params
     *
     * @throws Exception
     */
    public function __construct(array $params = [])
    {
        parent::__construct();

        foreach ($params as $ontology => $class) {
            // It must be the name of ontology
            if (is_string($ontology)) {
                // It's an external ontology
                if (null !== $class) {
                    Ontology::add($ontology, $class);
                }
                // internal : it's an integer key
            } else {
                Ontology::load($class);
            }
        }
    }
}
