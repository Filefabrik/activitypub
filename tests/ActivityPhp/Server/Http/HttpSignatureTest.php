<?php

namespace ActivityPhpTest\Server\Http;

use ActivityPhp\Server;
use ActivityPhp\Server\Http\HttpSignature;
use Exception;
use GuzzleHttp\Psr7\Request;
use phpseclib3\Crypt\PublicKeyLoader;
use PHPUnit\Framework\TestCase;
use Psr\Log\NullLogger;

/*
 * These scenarios are around verifying an HTTP signature
 *
 * Requests are sent from localhost:8001 (distant)
 */
final class HttpSignatureTest extends TestCase
{
    /**
     * Check that a given request is correctly signed
     *
     * @throws \Exception
     * @throws \Exception
     */
    public function testValidSignature(): void
    {
        $server = new Server([
            'logger' => [
                'driver' => NullLogger::class,
            ],
            'cache'  => [
                'enabled' => false,
            ],
        ]);

        $payload = json_encode([]);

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

        $plaintext = "(request-target) post $path\nhost: $host\ndate: $date";

        $signature = $rsa->sign($plaintext);

        /* ------------------------------------------------------------------
         | Prepare request
         | ------------------------------------------------------------------ */

        $request = new \GuzzleHttp\Psr7\Request('POST', 'http://localhost:8000'.$path, body: $payload)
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

        $httpSignature = new HttpSignature($server);

        // Assert verify method returns true
        $this->assertEquals(
            true,
            $httpSignature->verify($request),
        );
    }

    /**
     * Check that the pattern used splitting signature
     * is working as intended
     *
     * @throws \Exception
     */
    public function testSplittingSignature(): void
    {
        $server = new Server([
            'logger' => [
                'driver' => NullLogger::class,
            ],
            'cache'  => [
                'enabled' => false,
            ],
        ]);

        $verifier = new HttpSignature($server);

        // Split a signature with headers but no algorithm
        $signature =
            'keyId="http://localhost:8001/accounts/bob#main-key",headers="(request-target) host date",signature="FbVtmZhMWrfbqQpXf1v86+ie/fL8Ng4O67PePKvxChnUtV7J8N6lndQcNfXcDuKDJ4Nda6gKUQabAF2JK2qeYPNZNJ1AdAa5Lak3hQd+rAbdMJdvQpzGhAaSWK6atqOTH9v2CWdjAQbzvY0nOfGiw3ymtDSvTL0pVlIvq116uMtci0WOHeIbuBSyzM23liJmBomlm4EeB3/V1BVWY2MwaQ1cHVzxR7epP6XYts3C1KbZrdMKxhlWJFLdbLy0YGu5HRkYZepAh2q2NriSikNg8YTJ67owgQv/LqhFKnObgZU6np54fBMSpg7eAdWSIbhhg1a/WHtzFicc9cgoWMRhEg=="';

        $split = $verifier->splitSignature($signature);

        $this->assertEquals($split, [
            'keyId'     => 'http://localhost:8001/accounts/bob#main-key',
            'algorithm' => '',
            'headers'   => ' host date',
            'signature' => 'FbVtmZhMWrfbqQpXf1v86+ie/fL8Ng4O67PePKvxChnUtV7J8N6lndQcNfXcDuKDJ4Nda6gKUQabAF2JK2qeYPNZNJ1AdAa5Lak3hQd+rAbdMJdvQpzGhAaSWK6atqOTH9v2CWdjAQbzvY0nOfGiw3ymtDSvTL0pVlIvq116uMtci0WOHeIbuBSyzM23liJmBomlm4EeB3/V1BVWY2MwaQ1cHVzxR7epP6XYts3C1KbZrdMKxhlWJFLdbLy0YGu5HRkYZepAh2q2NriSikNg8YTJ67owgQv/LqhFKnObgZU6np54fBMSpg7eAdWSIbhhg1a/WHtzFicc9cgoWMRhEg==',
        ]);

        // Split a signature with headers and algorithm
        $signature =
            'keyId="http://localhost:8001/accounts/bob#main-key",algorithm="rsa-sha256",headers="(request-target) host date",signature="FbVtmZhMWrfbqQpXf1v86+ie/fL8Ng4O67PePKvxChnUtV7J8N6lndQcNfXcDuKDJ4Nda6gKUQabAF2JK2qeYPNZNJ1AdAa5Lak3hQd+rAbdMJdvQpzGhAaSWK6atqOTH9v2CWdjAQbzvY0nOfGiw3ymtDSvTL0pVlIvq116uMtci0WOHeIbuBSyzM23liJmBomlm4EeB3/V1BVWY2MwaQ1cHVzxR7epP6XYts3C1KbZrdMKxhlWJFLdbLy0YGu5HRkYZepAh2q2NriSikNg8YTJ67owgQv/LqhFKnObgZU6np54fBMSpg7eAdWSIbhhg1a/WHtzFicc9cgoWMRhEg=="';

        $split = $verifier->splitSignature($signature);

        $this->assertEquals($split, [
            'keyId'     => 'http://localhost:8001/accounts/bob#main-key',
            'algorithm' => 'rsa-sha256',
            'headers'   => ' host date',
            'signature' => 'FbVtmZhMWrfbqQpXf1v86+ie/fL8Ng4O67PePKvxChnUtV7J8N6lndQcNfXcDuKDJ4Nda6gKUQabAF2JK2qeYPNZNJ1AdAa5Lak3hQd+rAbdMJdvQpzGhAaSWK6atqOTH9v2CWdjAQbzvY0nOfGiw3ymtDSvTL0pVlIvq116uMtci0WOHeIbuBSyzM23liJmBomlm4EeB3/V1BVWY2MwaQ1cHVzxR7epP6XYts3C1KbZrdMKxhlWJFLdbLy0YGu5HRkYZepAh2q2NriSikNg8YTJ67owgQv/LqhFKnObgZU6np54fBMSpg7eAdWSIbhhg1a/WHtzFicc9cgoWMRhEg==',
        ]);

        // Split a signature with headers (headers contains hyphens), algorithm.
        // For informtion, the following signature is false, no problem here as
        // we're only testing split HTTP signature component. Verification is
        // made after
        $signature =
            'keyId="http://localhost:8001/accounts/bob#main-key",algorithm="rsa-sha256",headers="(request-target) host content-type digest date",signature="FbVtmZhMWrfbqQpXf1v86+ie/fL8Ng4O67PePKvxChnUtV7J8N6lndQcNfXcDuKDJ4Nda6gKUQabAF2JK2qeYPNZNJ1AdAa5Lak3hQd+rAbdMJdvQpzGhAaSWK6atqOTH9v2CWdjAQbzvY0nOfGiw3ymtDSvTL0pVlIvq116uMtci0WOHeIbuBSyzM23liJmBomlm4EeB3/V1BVWY2MwaQ1cHVzxR7epP6XYts3C1KbZrdMKxhlWJFLdbLy0YGu5HRkYZepAh2q2NriSikNg8YTJ67owgQv/LqhFKnObgZU6np54fBMSpg7eAdWSIbhhg1a/WHtzFicc9cgoWMRhEg=="';

        $split = $verifier->splitSignature($signature);

        $this->assertEquals($split, [
            'keyId'     => 'http://localhost:8001/accounts/bob#main-key',
            'algorithm' => 'rsa-sha256',
            'headers'   => ' host content-type digest date',
            'signature' => 'FbVtmZhMWrfbqQpXf1v86+ie/fL8Ng4O67PePKvxChnUtV7J8N6lndQcNfXcDuKDJ4Nda6gKUQabAF2JK2qeYPNZNJ1AdAa5Lak3hQd+rAbdMJdvQpzGhAaSWK6atqOTH9v2CWdjAQbzvY0nOfGiw3ymtDSvTL0pVlIvq116uMtci0WOHeIbuBSyzM23liJmBomlm4EeB3/V1BVWY2MwaQ1cHVzxR7epP6XYts3C1KbZrdMKxhlWJFLdbLy0YGu5HRkYZepAh2q2NriSikNg8YTJ67owgQv/LqhFKnObgZU6np54fBMSpg7eAdWSIbhhg1a/WHtzFicc9cgoWMRhEg==',
        ]);
    }

    /**
     * Check that a given request is correctly signed
     * With an optional headers not specified (fallback on date)
     *
     * @throws \Exception
     * @throws \Exception
     */
    public function testValidSignatureWithFallbackHeaders(): void
    {
        $server = new Server([
            'logger' => [
                'driver' => NullLogger::class,
            ],
            'cache'  => [
                'enabled' => false,
            ],
        ]);

        $payload = json_encode([]);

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

        $plaintext = "(request-target) post $path\ndate: $date";
        $signature = $rsa->sign($plaintext);

        /* ------------------------------------------------------------------
         | Prepare request
         | ------------------------------------------------------------------ */

        $request = new \GuzzleHttp\Psr7\Request('POST', 'http://localhost:8000'.$path, body: $payload)
            ->withHeader(
                'accept',
                'application/activity+json',
            )
            // Signature: keyId="<URL>",headers="(request-target) host date",signature="<SIG>"
            ->withHeader(
                'Signature',
                'keyId="http://localhost:8001/accounts/bob#main-key",signature="'.base64_encode($signature).'"',
            )
            ->withHeader('host', $host)
            ->withHeader('date', $date)
        ;

        $httpSignature = new HttpSignature($server);

        // Assert verify method returns true
        $this->assertEquals(
            true,
            $httpSignature->verify($request),
        );
    }

    /**
     * Check that it returns false when signature header is not
     * specified
     *
     * @throws \Exception
     * @throws \Exception
     */
    public function testWrongSignatureMissingSignatureHeader(): void
    {
        $server = new Server([
            'logger' => [
                'driver' => NullLogger::class,
            ],
            'cache'  => [
                'enabled' => false,
            ],
        ]);

        $payload = json_encode([]);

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

        $plaintext = "(request-target) post $path\nhost: $host\ndate: $date";
        $signature = $rsa->sign($plaintext);

        /* ------------------------------------------------------------------
         | Prepare request
         | ------------------------------------------------------------------ */
        $request       = new \GuzzleHttp\Psr7\Request('POST', 'http://localhost:8000'.$path, body: $payload)
            ->withHeader(
                'accept',
                'application/activity+json',
            )
            ->withHeader('host', $host)
            ->withHeader('date', $date)
        ;
        $httpSignature = new HttpSignature($server);

        // Assert verify method returns false
        $this->assertEquals(
            false,
            $httpSignature->verify($request),
        );
    }

    /**
     * Check that it returns false when keyId is not specified
     *
     * @throws \Exception
     * @throws \Exception
     */
    public function testWrongSignatureMissingKeyId(): void
    {
        $server = new Server([
            'logger' => [
                'driver' => NullLogger::class,
            ],
            'cache'  => [
                'enabled' => false,
            ],
        ]);

        $payload = json_encode([]);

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
                'headers="(request-target) host date",signature="'.base64_encode($signature).'"',
            )
            ->withHeader('host', $host)
            ->withHeader('date', $date)
        ;

        $httpSignature = new HttpSignature($server);

        // Assert verify method returns false
        $this->assertEquals(
            false,
            $httpSignature->verify($request),
        );
    }

    /**
     * Check that it returns false when signature is not specified
     *
     * @throws \Exception
     * @throws \Exception
     */
    public function testWrongSignatureMissingSignature(): void
    {
        $server = new Server([
            'logger' => [
                'driver' => NullLogger::class,
            ],
            'cache'  => [
                'enabled' => false,
            ],
        ]);

        $payload = json_encode([]);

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
                'keyId="http://localhost:8001/accounts/bob#main-key",headers="(request-target) host date"',
            )
            ->withHeader('host', $host)
            ->withHeader('date', $date)
        ;

        $httpSignature = new HttpSignature($server);

        // Assert verify method returns false
        $this->assertEquals(
            false,
            $httpSignature->verify($request),
        );
    }

    /**
     * Check that it throws an Exception when actor does not exist
     */
    public function testWrongSignatureActorDoesNotExist(): void
    {
        $this->expectException(Exception::class);

        $server = new Server([
            'logger' => [
                'driver' => NullLogger::class,
            ],
            'cache'  => [
                'enabled' => false,
            ],
        ]);

        $payload = json_encode([]);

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
                'keyId="http://localhost:8001/accounts/bobb#main-key",headers="(request-target) host date",signature="'.base64_encode(
                    $signature,
                ).'"',
            )
            ->withHeader('host', $host)
            ->withHeader('date', $date)
        ;

        $httpSignature = new HttpSignature($server);
        $httpSignature->verify($request);
    }

    /**
     * Check that it returns false when signature is not verified
     *
     * @throws \Exception
     * @throws \Exception
     */
    public function testWrongSignatureNotVerifiedSignature(): void
    {
        $server = new Server([
            'logger' => [
                'driver' => NullLogger::class,
            ],
            'cache'  => [
                'enabled' => false,
            ],
        ]);

        $payload = json_encode([]);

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
            // date has wrong format
            ->withHeader('date', date('Y-m-d'))
        ;

        $httpSignature = new HttpSignature($server);

        // Assert verify method returns false
        $this->assertEquals(
            false,
            $httpSignature->verify($request),
        );
    }
}
