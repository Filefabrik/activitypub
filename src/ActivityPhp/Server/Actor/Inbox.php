<?php

/*
 * This file is part of the ActivityPhp package.
 *
 * Copyright (c) landrok at github.com/landrok
 *
 * For the full copyright and license information, please see
 * <https://github.com/landrok/activitypub/blob/master/LICENSE>.
 */

namespace ActivityPhp\Server\Actor;

use ActivityPhp\Server;
use ActivityPhp\Server\Actor;
use ActivityPhp\Server\Helper;
use ActivityPhp\Server\Http\HttpSignature;
use ActivityPhp\Type;
use ActivityPhp\Type\Util;
use Exception;
use Filefabrik\Rfc9421\Exceptions\AbstractRfc9421Exception;
use Filefabrik\Rfc9421\SigningConfiguration;
use Filefabrik\Rfc9421\VerifyRequest;
use Filefabrik\Rfc9421\VerifyRequestPrepare;
use GuzzleHttp\Psr7\Response;
use Psr\Http\Message\RequestInterface;

/**
 * A server-side inbox
 */
class Inbox extends AbstractBox
{
    /**
     * Inbox constructor
     *
     * @param \ActivityPhp\Server\Actor $actor  An actor
     * @param \ActivityPhp\Server       $server todo check sending server
     *
     * @throws \Exception
     * @throws \Exception
     */
    public function __construct(Actor $actor, Server $server)
    {
        $server->logger()
               ->info(
                   $actor->get('preferredUsername').':'.__METHOD__,
               )
        ;
        parent::__construct($actor, $server);
    }

    /**
     * Post a message to current actor
     * Todo, with old signing must also configurable
     *
     * @param RequestInterface $request
     *
     * @throws \Exception
     * @return \GuzzleHttp\Psr7\Response
     */
    public function post(RequestInterface $request): Response
    {
        $this->server->logger()
                     ->info(
                         $this->actor->get('preferredUsername').':'.__METHOD__,
                     )
        ;

        /**
         * Detector
         */
        try {
            // Check accept header
            Helper::validateAcceptHeader($this->getAcceptHeader($request), true);

            // Check current actor can post

            // Get content
            $payload = Util::decodeJson($this->getBodyFromRequest($request));

            // Cast as an ActivityStreams type
            $activity = Type::create($payload);
        } catch (Exception $exception) {
            $this->getServer()
                 ->logger()
                 ->error(
                     $this->actor->get()->preferredUsername.':'.__METHOD__,
                     [
                         $exception->getMessage(),
                     ],
                 )
            ;

            return new Response(400);
        }
        /**
         * old way
         */
        if (!$request->hasHeader('signature-input')) {
            $httpSignature = new HttpSignature($this->server);
            if ($httpSignature->verify($request)) {
                return new Response(201);
            }

            return new Response(403);
        }

        return $this->verifySignature($request);
    }

    private function getAcceptHeader(RequestInterface $request): string
    {
        return $request->getHeaderLine('accept');
    }

    private function getBodyFromRequest(RequestInterface $request): string
    {
        return (string)$request->getBody();
    }

    /**
     * @throws \Exception
     */
    private function verifySignature(RequestInterface $request): Response
    {
        $verifierConfiguration = new SigningConfiguration();

        /*
         * on recipient-side of the request you can also check, that all you are expecting signed components was signed by the sender
         */

        $verifyPrepareInstance = new VerifyRequestPrepare(
            message             : $request,
            signingConfiguration: $verifierConfiguration,
        );

        try {
            $verifyPrepareInstance->prepareVerification();
        } catch (AbstractRfc9421Exception $rfc9421Exception) {
            echo $rfc9421Exception->getMessage();

            return new Response(403);
        }

        $actor = $this->server->actor($verifyPrepareInstance->signingConfiguration->getMetadata()->keyid);

        $verifyPrepareInstance->signingConfiguration->setPublicPem($actor->getPublicKeyPem());

        $verifyRequest = new VerifyRequest($verifyPrepareInstance);
        try {
            $verifyRequest->verifying();
        } catch (AbstractRfc9421Exception$AbstractRfc9421Exception) {
            echo $AbstractRfc9421Exception->getMessage();

            return new Response(403);
        }

        return new Response(201);
    }
}
