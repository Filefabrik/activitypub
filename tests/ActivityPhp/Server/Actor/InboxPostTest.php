<?php

namespace ActivityPhpTest\Server\Actor;

use ActivityPhp\Server;
use ActivityPhp\Type;
use ActivityPhpTest\Helpers\InternalTestCase;
use ActivityPhpTest\Helpers\PemLoader;
use Exception;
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
final class InboxPostTest extends InternalTestCase
{
    /**
     * Check that a given request is correctly signed
     *
     * @throws \GuzzleHttp\Exception\GuzzleException
     * @throws JsonException
     * @throws \Psr\Cache\InvalidArgumentException
     * @throws Exception
     */
    public function testValidSignature(): void
    {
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

        $rsa = PublicKeyLoader::loadPrivateKey(PemLoader::getDistantPrivatePem())
                              ->withHash('sha256')
        ; // private key

        $plaintext = "(request-target) post $path\nhost: $host\ndate: $date";
        $signature = $rsa->sign($plaintext);

        /* ------------------------------------------------------------------
         | Prepare request
         | ------------------------------------------------------------------ */

        $request = new Request('POST', 'http://localhost:8000'.$path, body: $payload)
            ->withHeader(
                'accept',
                'application/activity+json',
            )

            // Signature: keyId="<URL>",headers="(request-target) host date",signature="<SIG>"
            ->withHeader(
                'Signature',
                'keyId="http://localhost:8001/accounts/bob#main-key",headers="(request-target) host date",signature="'.base64_encode(
                    $signature,
                ).'"',
            )
            ->withHeader('host', $host)
            ->withHeader('date', $date)
        ;

        $response = $server->inbox('bob@localhost:8000')
                           ->post($request)
        ;

        // Assert HTTP status code
        self::assertEquals(
            201,
            $response->getStatusCode(),
        );
    }
}
