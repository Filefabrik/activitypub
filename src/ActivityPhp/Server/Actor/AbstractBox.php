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

use ActivityPhp\Contracts\ServerActorInterface;
use ActivityPhp\Server;
use ActivityPhp\Type;
use ActivityPhp\Type\Core\Interfaces\AbstractObjectInterface;
use ActivityPhp\Type\Core\Interfaces\AbstractObjectTypeInterface;
use Exception;
use Psr\Log\LoggerInterface;

/**
 * A base class for server-side box
 */
abstract class AbstractBox
{
    /**
     * Maximum items to returns while fetching data
     */
    public const int MAX_ITEMS = 100;

    /**
     * A box definition
     *
     */
    protected ?Type\Core\OrderedCollection $orderedCollection = null;

    /**
     * Box constructor
     *
     * @throws Exception
     */
    public function __construct(protected ServerActorInterface $actor, protected Server $server)
    {
        $server->logger()
               ?->info(
                   sprintf('%s:%s', $actor->getActorProperty('preferredUsername'), __METHOD__),
               )
        ;
    }

    /**
     * Wrap an object into a Create activity
     *
     * @see    https://www.w3.org/TR/activitypub/#object-without-create
     *
     * @throws Exception
     */
    protected function wrapObject(
        AbstractObjectTypeInterface|Type\Core\Interfaces\ActorInterface|Type\Core\Interfaces\LinkInterface|AbstractObjectInterface $object,
    ): AbstractObjectInterface {
        /** @var \ActivityPhp\Type\Core\Interfaces\ActivityCreateInterface $activity */

        $activity = Type::createActivity('Create', [
            '@context'  => $object->get('@context'),
            'actor'     => $this->actorUrl(),
            'published' => $object->get('published') ?? date('Y-m-dTH:i:sZ'),
        ]);

        if (isset($object->to)) {
            $activity->to = $object->to;
        }

        if (isset($object->cc)) {
            $activity->cc = $object->cc;
        }

        // @see https://www.w3.org/TR/activitypub/#create-activity-outbox
        // Set attributedTo property
        $copy = $object->copy()
                       ->set('@context', null)
                       ->set('attributedTo', $activity->actor)
        ;

        // Create a local id for object
        // @todo A copy of this object should be created
        $copy->id = $this->config('instance.scheme')
            .'://'
            .$this->config('instance.host')
            .preg_replace(
                ['/<handle>/', '/<id>/'],
                [$this->actor->get()->preferredUsername, 'new-id'],
                $this->config('instance.notePath'),
            );

        // Create an id for activity
        // @todo An id must be generated for the activity
        $activity->id = $this->config('instance.scheme')
            .'://'
            .$this->config('instance.host')
            .preg_replace(
                ['/<handle>/', '/<id>/'],
                [$this->actor->get()->preferredUsername, 'new-id'],
                $this->config('instance.activityPath'),
            );

        // Attach as an object property
        $activity->object = $copy->toArray();

        return $activity;
    }

    /**
     * Get actor id
     *
     * @throws Exception
     * @todo Handle non local actors
     */
    protected function actorUrl(): string
    {
        return $this->config('instance.scheme')
            .'://'
            .$this->config('instance.host')
            .preg_replace(
                ['/<handle>/'],
                [$this->actor->get('preferredUsername')],
                $this->config('instance.actorPath'),
            );
    }

    /**
     * Configuration shortcut
     *
     * @throws Exception
     * @throws Exception
     * @return mixed     A configuration parameter or an instance of
     *                   \ActivityPhp\Server\Configuration\AbstractConfiguration
     */
    public function config(string $param): mixed
    {
        return $this->getServer()
                    ->config($param)
        ;
    }

    /**
     * Server instance getter
     *
     * @return \ActivityPhp\Server
     */
    public function getServer(): Server
    {
        return $this->server;
    }

    protected function serverLogger(): ?LoggerInterface
    {
        return $this->server->logger();
    }
}
