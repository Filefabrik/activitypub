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

use ActivityPhp\Rfc9421Helper\RequestTransform;
use ActivityPhp\Server;
use ActivityPhp\Server\Actor;
use ActivityPhp\Server\Helper;
use ActivityPhp\Type;
use ActivityPhp\Type\Util;
use Exception;
use Filefabrik\Rfc9421\Exceptions\AbstractRfc9421Exception;
use Filefabrik\Rfc9421\SigningConfiguration;
use Filefabrik\Rfc9421\VerifyRequest;
use Filefabrik\Rfc9421\VerifyRequestPrepare;
use Psr\Http\Message\RequestInterface;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;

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
     * @param \Symfony\Component\HttpFoundation\Request|RequestInterface $request
     *
     * @throws \Exception
     * @throws \Exception
     * @return \Symfony\Component\HttpFoundation\Response
     */
    public function post(Request|RequestInterface $request): Response
    {
        $this->server->logger()
                     ->info(
                         $this->actor->get('preferredUsername').':'.__METHOD__,
                     )
        ;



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

            return new Response('', 400);
        }

        return $this->verifySignature($request);
    }

    private function getAcceptHeader(Request|RequestInterface $request)
    {
        if (method_exists($request, 'getHeaderLine')) {
            return $request->getHeaderLine('accept');
        }

        return $request->headers->get('accept');
    }

    private function getBodyFromRequest(Request|RequestInterface $request): string
    {
        if (method_exists($request, 'getBody')) {
            return (string)$request->getBody();
        }

        return $request->getContent();
    }

    private function verifySignature(Request|RequestInterface $symfonyRequest): Response
    {
        $psrRequest = RequestTransform::transform($symfonyRequest);

        $verifierConfiguration = new SigningConfiguration();

        /*
         * on recipient-side of the request you can also check, that all you are expecting signed components was signed by the sender
         */

        $verifyPrepareInstance = new VerifyRequestPrepare(
            message             : $psrRequest,
            signingConfiguration: $verifierConfiguration,
        );

        try {
            $verifyPrepareInstance->prepareVerification();
        } catch (AbstractRfc9421Exception $rfc9421Exception) {
            echo $rfc9421Exception->getMessage();

            return new Response('', 403);
        }

        $actor = $this->server->actor($verifyPrepareInstance->signingConfiguration->getMetadata()->keyid);

        $verifyPrepareInstance->signingConfiguration->setPublicPem($actor->getPublicKeyPem());

        $verifyRequest = new VerifyRequest($verifyPrepareInstance);
        try {
            $verifyRequest->verifying();
        } catch (AbstractRfc9421Exception$AbstractRfc9421Exception) {
            echo $AbstractRfc9421Exception->getMessage();

            return new Response('', 403);
        }

        return new Response('', 201);
    }
}
