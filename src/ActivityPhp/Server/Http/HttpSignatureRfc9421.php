<?php

declare(strict_types=1);

namespace ActivityPhp\Server\Http;

use ActivityPhp\Server;
use Exception;
use Filefabrik\Rfc9421\Enums\DerivedComponentEnum;
use Filefabrik\Rfc9421\RequestSigner;
use Filefabrik\Rfc9421\SigningComponents;
use Filefabrik\Rfc9421\SigningConfiguration;
use Nyholm\Psr7\Factory\Psr17Factory;
use phpseclib3\Crypt\PublicKeyLoader;
use PHPUnit\Framework\TestCase;
use Psr\Log\NullLogger;
use Symfony\Bridge\PsrHttpMessage\Factory\PsrHttpFactory;
use Symfony\Component\HttpFoundation\Request;

/**
 * work with newer Format
 */
final class HttpSignatureRfc9421 extends TestCase
{
    /**
     * Check that a given request is correctly signed
     *
     * @throws \Exception
     */
    public function testValidSignature(): void
    {
        require dirname(__DIR__, 4).'/vendor/filefabrik/rfc9421/src/register-openssl-signing-verify.php';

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

        $fPath = dirname(__DIR__, 4).'/tests/WebServer/distant/keys/private.pem';
        $rsa   = PublicKeyLoader::loadPrivateKey(file_get_contents($fPath))
                                ->withHash('sha256')
        ; // private key

        /* ------------------------------------------------------------------
         | Prepare request
         | ------------------------------------------------------------------ */
        $symfonyRequest = Request::create(
            'http://localhost:8000'.$path,
            'POST',
            [], // parameters
            [], // cookies
            [], // files
            $_SERVER,
            $payload,
        );

        $symfonyRequest->headers->set('accept', 'application/activity+json');

        $components = new SigningComponents()->sign(DerivedComponentEnum::authority);

        $signingConfiguration = new SigningConfiguration($components)->withContentDigest('sha256')
                                                                     ->setKeyid(
                                                                         'http://localhost:8001/accounts/bob#main-key',
                                                                     )
                                                                     ->setPrivatePem($rsa)
        ;

        $symfonyRequest->headers->set('host', $host);
        $symfonyRequest->headers->set('date', $date);

        $psr17Factory   = new Psr17Factory();
        $psrHttpFactory = new PsrHttpFactory($psr17Factory, $psr17Factory, $psr17Factory, $psr17Factory);
        $psrRequest     = $psrHttpFactory->createRequest($symfonyRequest);
        $httpSignature  = new HttpSignature($server);

        $signer  = new RequestSigner($psrRequest, $signingConfiguration);
        $request = $signer->sign();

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
     * With a optionnal headers not specified (fallback on date)
     *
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
                              ->withHash("sha256")
        ; // private key

        $plaintext = "(request-target) post $path\ndate: $date";
        $signature = $rsa->sign($plaintext);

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

        $request->headers->set('accept', 'application/activity+json');

        // Signature: keyId="<URL>",headers="(request-target) host date",signature="<SIG>"
        $request->headers->set(
            'Signature',
            'keyId="http://localhost:8001/accounts/bob#main-key",signature="'.base64_encode($signature).'"',
        );
        $request->headers->set('host', $host);
        $request->headers->set('date', $date);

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
                              ->withHash("sha256")
        ; // private key

        $plaintext = "(request-target) post $path\nhost: $host\ndate: $date";
        $signature = $rsa->sign($plaintext);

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

        $request->headers->set('accept', 'application/activity+json');

        // Signature: keyId="<URL>",headers="(request-target) host date",signature="<SIG>"
        $request->headers->set('host', $host);
        $request->headers->set('date', $date);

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
                              ->withHash("sha256")
        ; // private key

        $plaintext = "(request-target) post $path\nhost: $host\ndate: $date";
        $signature = $rsa->sign($plaintext);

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

        $request->headers->set('accept', 'application/activity+json');

        // Signature: keyId="<URL>",headers="(request-target) host date",signature="<SIG>"
        $request->headers->set(
            'Signature',
            'headers="(request-target) host date",signature="'.base64_encode($signature).'"',
        );
        $request->headers->set('host', $host);
        $request->headers->set('date', $date);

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
                              ->withHash("sha256")
        ; // private key

        $plaintext = "(request-target) post $path\nhost: $host\ndate: $date";
        $signature = $rsa->sign($plaintext);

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

        $request->headers->set('accept', 'application/activity+json');

        // Signature: keyId="<URL>",headers="(request-target) host date",signature="<SIG>"
        $request->headers->set(
            'Signature',
            'keyId="http://localhost:8001/accounts/bob#main-key",headers="(request-target) host date"',
        );
        $request->headers->set('host', $host);
        $request->headers->set('date', $date);

        $httpSignature = new HttpSignature($server);

        // Assert verify method returns false
        $this->assertEquals(
            false,
            $httpSignature->verify($request),
        );
    }

    /**
     * Check that it throws an Exception when actor does not exist
     *
     * @throws \Exception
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
                              ->withHash("sha256")
        ; // private key

        $plaintext = "(request-target) post $path\nhost: $host\ndate: $date";
        $signature = $rsa->sign($plaintext);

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

        $request->headers->set('accept', 'application/activity+json');

        // Signature: keyId="<URL>",headers="(request-target) host date",signature="<SIG>"
        $request->headers->set(
            'Signature',
            'keyId="http://localhost:8001/accounts/bobb#main-key",headers="(request-target) host date",signature="'.base64_encode(
                $signature,
            ).'"',
        );
        $request->headers->set('host', $host);
        $request->headers->set('date', $date);

        $httpSignature = new HttpSignature($server);
        $httpSignature->verify($request);
    }

    /**
     * Check that it returns false when signature is not verified
     *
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
                              ->withHash("sha256")
        ; // private key

        $plaintext = "(request-target) post $path\nhost: $host\ndate: $date";
        $signature = $rsa->sign($plaintext);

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

        $request->headers->set('accept', 'application/activity+json');

        // Signature: keyId="<URL>",headers="(request-target) host date",signature="<SIG>"
        $request->headers->set(
            'Signature',
            'keyId="http://localhost:8001/accounts/bob#main-key",headers="(request-target) host date",signature="'.base64_encode(
                $signature,
            ).'"',
        );
        $request->headers->set('host', $host);
        $request->headers->set('date', date('Y-m-d'));

        $httpSignature = new HttpSignature($server);

        // Assert verify method returns false
        $this->assertEquals(
            false,
            $httpSignature->verify($request),
        );
    }
}
