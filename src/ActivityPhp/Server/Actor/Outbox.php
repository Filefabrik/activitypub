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

namespace ActivityPhp\Server\Actor;

use ActivityPhp\Server\Activity\HandlerInterface;
use ActivityPhp\Server\Helper;
use ActivityPhp\Type;
use ActivityPhp\Type\Core\Interfaces\AbstractObjectInterface;
use ActivityPhp\Type\Core\Interfaces\ActivityInterface;
use ActivityPhp\Type\Core\OrderedCollection;
use ActivityPhp\Type\Util;
use Exception;
use GuzzleHttp\Psr7\Response;
use Psr\Http\Message\RequestInterface;
use Psr\Http\Message\ResponseInterface;
use RuntimeException;

/**
 * A server-side outbox
 */
final class Outbox extends AbstractBox
{
    /**
     * Get items from an outbox
     *
     * @param string $url A page URL
     *
     * @throws \ActivityPhp\Exceptions\ValueExceptionActivityPub
     * @throws \GuzzleHttp\Exception\GuzzleException
     * @throws \Psr\Cache\InvalidArgumentException
     * @throws Exception
     */
    public function getPage(string $url): AbstractObjectInterface|ActivityInterface
    {
        $this->server->logger()
                     ?->info(
                         $this->actor->webfinger()
                                     ->getHandle().':'.__METHOD__,
                         [$url],
                     )
        ;

        return Type::create(Helper::fetch($url));
    }

    /**
     * Post a message to the world
     *
     * @throws Exception
     */
    public function post(RequestInterface $request): ResponseInterface
    {
        // todo with signed request

        try {
            // Check accept header
            Helper::validateAcceptHeader(
                $request->getHeaderLine('accept'),
                true,
            );

            // Check current actor can post

            // Get content
            $payload = Util::decodeJson(
                (string)$request->getBody(),
            );

            // Cast as an ActivityStreams type
            $abstractObjectType = Type::create($payload);
        } catch (Exception $exception) {
            $this->getServer()
                 ->logger()
                 ?->error(
                     $this->actor->getActorProperty('preferredUsername').':'.__METHOD__,
                     [
                         $exception->getMessage(),
                     ],
                 )
            ;

            return new Response(400);
        }

        // Log
        $this->getServer()
             ->logger()
             ?->debug(
                 $this->actor->getActorProperty('preferredUsername').':'.__METHOD__.'(starting)',
                 $abstractObjectType->toArray(),
             )
        ;

        // If it's not an activity, wrap into a Create activity
        if (!Util::subclassOf($abstractObjectType, ActivityInterface::class)) {
            $abstractObjectType = $this->wrapObject($abstractObjectType);
        }

        // Clients submitting the following activities to an outbox MUST
        // provide the object property in the activity:
        //  Create, Update, Delete, Follow,
        //  Add, Remove, Like, Block, Undo
        if (!isset($abstractObjectType->object)) {
            throw new RuntimeException(
                "A posted activity must have an 'object' property",
            );
        }

        // Prepare an activity handler
        $handler = sprintf('\ActivityPhp\Server\Activity\%sHandler', $abstractObjectType->getType());

        if (!class_exists($handler)) {
            throw new RuntimeException(
                sprintf("No handler has been defined for this activity '%s'", $abstractObjectType->getType()),
            );
        }

        // Handle activity
        $handler = new $handler($abstractObjectType);

        if (!($handler instanceof HandlerInterface)) {
            throw new RuntimeException(
                sprintf('An activity handler must implement %s', HandlerInterface::class),
            );
        }

        // Log
        $this->serverLogger()
             ?->debug(
                 $this->actor->getActorProperty('preferredUsername').':'.__METHOD__.'(posted)',
                 $abstractObjectType->toArray(),
             )
        ;

        // Return a standard HTTP Response
        return $handler->handle()
                       ->getResponse()
        ;
    }

    /**
     * Fetch an outbox
     *
     * @throws \ActivityPhp\Exceptions\ValueExceptionActivityPub
     * @throws \GuzzleHttp\Exception\GuzzleException
     * @throws \Psr\Cache\InvalidArgumentException
     * @throws Exception
     */
    public function get(): ?OrderedCollection
    {
        if ($this->orderedCollection instanceof OrderedCollection) {
            return $this->orderedCollection;
        }

        $this->serverLogger()
             ?->info(
                 $this->actor->webfinger()
                             ->getHandle().':'.__METHOD__,
             )
        ;

        $url = $this->actor->get('outbox');

        if ('' === $url) {
            $this->server->logger()
                         ->warning(
                             $this->actor->webfinger()
                                         ->getHandle()
                             .': Outbox is not defined',
                         )
            ;

            return null;
        }
        $fetched                 = Helper::fetch($url);
        $this->orderedCollection = Type::create($fetched);

        return $this->orderedCollection;
    }
}
