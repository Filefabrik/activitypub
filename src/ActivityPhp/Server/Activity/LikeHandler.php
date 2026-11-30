<?php

/*
 * This file is part of the ActivityPhp package.
 *
 * Copyright (c) landrok at github.com/landrok
 *
 * For the full copyright and license information, please see
 * <https://github.com/landrok/activitypub/blob/master/LICENSE>.
 */

namespace ActivityPhp\Server\Activity;

use ActivityPhp\Type\Core\Interfaces\ActivityInterface;
use Exception;

/**
 * A Like activity handler
 */
class LikeHandler extends AbstractHandler
{
    /**
     * Constructor
     */
    public function __construct(private readonly ActivityInterface $activity)
    {
        parent::__construct();
    }

    /**
     * Handle activity
     *
     * @throws Exception
     * @return $this
     */
    public function handle(): static
    {
        $response = $this->getResponse();
        $id       = (string)$this->activity->get('id');
        $this->setResponse(
            $response->withStatus(201)
                     ->withHeader(
                         'location',
                         $id,
                     ),
        );

        return $this;
    }
}
