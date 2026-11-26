<?php

namespace ActivityPhpTest\Server;

use ActivityPhp\Rfc9421Helper\RequestTransform;
use ActivityPhp\Server;
use ActivityPhp\Type;
use Filefabrik\Rfc9421\Enums\DerivedComponentEnum;
use Filefabrik\Rfc9421\Enums\DigestAlgorithmsEnum;
use Filefabrik\Rfc9421\Enums\SigningEnum;
use Filefabrik\Rfc9421\RequestSigner;
use Filefabrik\Rfc9421\SigningComponents;
use Filefabrik\Rfc9421\SigningConfiguration;
use phpseclib3\Crypt\PublicKeyLoader;
use PHPUnit\Framework\TestCase;
use Psr\Log\NullLogger;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;

/*
 * These scenarios are around receiving a POST on a local INBOX
 *
 * Requests are sent from localhost:8001 (distant)
 *                   to   localhost:8000 (local)
 */
class InboxPostRfc9421Test extends TestCase
{
    /**
     * Check that a given request is correctly signed
     *
     * @throws \Exception
     */
    public function testValidSignature(): void
    {
        /**
         * sign a request
         */

        $server = new Server([
            'instance' => [
                'host'      => 'localhost',
                'port'      => 8000,
                'debug'     => true,
                'actorPath' => '/accounts/<handle>',
            ],
            'logger'   => [
                'driver' => NullLogger::class,
            ],
            'http'     => [
                'timeout' => 15,
            ],
            'cache'    => [
                'enabled' => false,
            ],
        ]);

        $signingComponents = new SigningComponents()->sign(DerivedComponentEnum::requestTarget)
                                                    ->sign('host')
                                                    ->sign('date')
                                                    ->sign('accept')
        ;

        $signingConfiguration = new SigningConfiguration()
            ->setSigningComponents($signingComponents)
            ->setSigningAlgorithm(SigningEnum::rsa_v_1_5_sha_256)
            ->setSignatureKeyName('mySig=')
            ->withContentDigest(DigestAlgorithmsEnum::sha512)
        ;

        // Create a response to a message for example
        $object = json_decode(
            ' {
                "id": "http://localhost:8001/accounts/bob/status/123",
                "type": "Note",
                "published": "'.date('Y-m-d\TH:i:s\Z').'",
                "attributedTo": "http://localhost:8001/accounts/bob",
                "inReplyTo": "http://localhost:8000/accounts/bob",
                "content": "<p>Hello world</p>",
                "to": "https://www.w3.org/ns/activitystreams#Public"
            }',
            true,
            512,
            JSON_THROW_ON_ERROR,
        );

        $payload = json_encode(
            Type::create([
                'type'   => 'Create',
                'object' => $object,
            ])
                ->toArray(),
            JSON_THROW_ON_ERROR,
        );

        /* ------------------------------------------------------------------
         | Prepare signature
         | ------------------------------------------------------------------ */
        $date = gmdate('D, d M Y H:i:s T', time());
        $host = 'localhost';
        $path = '/my-path?q=ok';

        $rsa = PublicKeyLoader::loadPrivateKey(
            file_get_contents(
                dirname(__DIR__, 2).'/WebServer/distant/keys/private.pem',
            ),
        )
                              ->withHash('sha256')
        ; // private key
        $signingConfiguration->setPrivatePem($rsa);

        /* ------------------------------------------------------------------
         | Prepare request
         | ------------------------------------------------------------------ */
        $request = Request::create(
            'http://localhost:8000'.$path,
            'POST',
            [], // parameters
            [], // cookies
            [], // files
            $_SERVER,
            $payload,
        );

        $signingConfiguration->setKeyid('http://localhost:8001/accounts/bob#main-key');
        $request->headers->set('accept', 'application/activity+json');

        $request->headers->set('host', $host);
        $request->headers->set('date', $date);

        $psrRequest = RequestTransform::transform($request);

        $requestSigner    = new RequestSigner($psrRequest, $signingConfiguration);
        $psrSignedRequest = $requestSigner->sign();

        $response = $server->inbox('bob@localhost:8000')
                           ->post($psrSignedRequest)
        ;

        // Assert response type
        $this->assertInstanceOf(Response::class, $response);

        // Assert HTTP status code
        $this->assertEquals(
            201,
            $response->getStatusCode(),
        );
    }
}
