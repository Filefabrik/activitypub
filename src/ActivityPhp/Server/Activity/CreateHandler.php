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

/**
 * A Creation activity handler
 */
class CreateHandler extends AbstractHandler
{
    /**
     * @var \ActivityPhp\Type\Core\AbstractActivity
     */
    private $activity;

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
     * @throws \Exception
     * @return $this
     */
    public function handle(): static
    {
        $res = $this->getResponse()
                    ->withStatus(201)
                    ->withHeader(
                        'location',
                        $this->activity->get('id'),
                    )
        ;
        $this->setResponse($res);

        return $this;
    }
}
