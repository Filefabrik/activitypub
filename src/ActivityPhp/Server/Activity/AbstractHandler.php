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

namespace ActivityPhp\Server\Activity;

use GuzzleHttp\Psr7\Response;
use Psr\Http\Message\ResponseInterface;

/**
 * Abstract class for all activity handlers
 */
abstract class AbstractHandler implements HandlerInterface
{

    private ResponseInterface $response;

    /**
     * Constructor
     */
    public function __construct()
    {
        $this->response = new Response();
    }

    /**
     * Get HTTP response instance
     *
     * @return Response
     */
    public function getResponse(): ResponseInterface
    {
        return $this->response;
    }

    protected function setResponse(ResponseInterface $response): static
    {
        $this->response = $response;

        return $this;
    }
}
