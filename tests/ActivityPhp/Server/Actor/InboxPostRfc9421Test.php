<?php

namespace ActivityPhpTest\Server\Actor;

use ActivityPhp\Server;
use ActivityPhp\Type;
use ActivityPhp\Utils\JsonDecode;
use ActivityPhpTest\Helpers\InternalTestCase;
use ActivityPhpTest\Helpers\PemLoader;
use Exception;
use Filefabrik\Rfc9421\Enums\DerivedComponentEnum;
use Filefabrik\Rfc9421\Enums\DigestAlgorithmsEnum;
use Filefabrik\Rfc9421\Enums\SigningEnum;
use Filefabrik\Rfc9421\RequestSigner;
use Filefabrik\Rfc9421\SigningComponents;
use Filefabrik\Rfc9421\SigningConfiguration;
use GuzzleHttp\Psr7\Request;
use JsonException;
use phpseclib3\Crypt\PublicKeyLoader;
use PHPUnit\Framework\Attributes\CoversClass;
use Psr\Log\NullLogger;

/*
 * These scenarios are around receiving a POST on a local INBOX
 *
 * Requests are sent from localhost:8001 (distant)
 *                   to   localhost:8000 (local)
 */
#[CoversClass(Server\Actor\Inbox::class)]
final class InboxPostRfc9421Test extends InternalTestCase
{
    /**
     * Check that a given request is correctly signed
     *
     * @throws \Filefabrik\Rfc9421\Exceptions\AlreadySetException
     * @throws \Filefabrik\Rfc9421\Exceptions\ContentDigestException
     * @throws \Filefabrik\Rfc9421\Exceptions\EmptyException
     * @throws \Filefabrik\Rfc9421\Exceptions\EnumTypeException
     * @throws \Filefabrik\Rfc9421\Exceptions\InvalidHeaderKeyException
     * @throws \Filefabrik\Rfc9421\Exceptions\MethodException
     * @throws \Filefabrik\Rfc9421\Exceptions\PrepareMethodsException
     * @throws \Filefabrik\Rfc9421\Exceptions\ProcessingException
     * @throws \Filefabrik\Rfc9421\Exceptions\SignatureException
     * @throws \Filefabrik\Rfc9421\Exceptions\SignatureExtractionException
     * @throws \Filefabrik\Rfc9421\Exceptions\StructuredFieldException
     * @throws \Filefabrik\Rfc9421\Exceptions\UnexpectedValue
     * @throws \GuzzleHttp\Exception\GuzzleException
     * @throws JsonException
     * @throws \Psr\Cache\InvalidArgumentException
     * @throws Exception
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
        $array = JsonDecode::toArray(
            '{
                "id": "http://localhost:8001/accounts/bob/status/123",
                "type": "Note",
                "published": "'.date('Y-m-d\TH:i:s\Z').'",
                "attributedTo": "http://localhost:8001/accounts/bob",
                "inReplyTo": "http://localhost:8000/accounts/bob",
                "content": "<p>Hello world</p>",
                "to": "https://www.w3.org/ns/activitystreams#Public"
            }',
        );

        $payload = json_encode(
            Type::create([
                'type'   => 'Create',
                'object' => $array,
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

        $rsa = PublicKeyLoader::loadPrivateKey(PemLoader::getDistantPrivatePem())
                              ->withHash('sha256')
        ; // private key
        $signingConfiguration->setPrivatePem($rsa);

        /* ------------------------------------------------------------------
         | Prepare request
         | ------------------------------------------------------------------ */
        $request = new Request('POST', 'http://localhost:8000'.$path, body: $payload);

        $signingConfiguration->setKeyid('http://localhost:8001/accounts/bob#main-key');
        $request = $request->withHeader('accept', 'application/activity+json')
                           ->withHeader('host', $host)
                           ->withHeader('date', $date)
        ;

        $requestSigner    = new RequestSigner($request, $signingConfiguration);
        $psrSignedRequest = $requestSigner->sign();

        $response = $server->inbox('bob@localhost:8000')
                           ->post($psrSignedRequest)
        ;

        // Assert HTTP status code
        self::assertEquals(
            201,
            $response->getStatusCode(),
        );
    }
}
