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

use ActivityPhp\Type\Core\AbstractActivity;
use Exception;

/**
 * A Like activity handler
 */
class LikeHandler extends AbstractHandler
{
    /**
     * @var \ActivityPhp\Type\Core\AbstractActivity
     */
    private AbstractActivity $activity;

    /**
     * Constructor
     *
     * @param \ActivityPhp\Type\Core\AbstractActivity $activity
     */
    public function __construct(AbstractActivity $activity)
    {
        parent::__construct();

        $this->activity = $activity;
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
