<?php

declare(strict_types=1);

namespace ActivityPhpTest\Server;

use ActivityPhp\Server;
use ActivityPhp\Server\Http\HttpSignature;
use ActivityPhpTest\Helpers\InternalTestCase;
use ActivityPhpTest\Helpers\PemLoader;
use Exception;
use Filefabrik\Rfc9421\Enums\DerivedComponentEnum;
use Filefabrik\Rfc9421\Enums\SigningEnum;
use Filefabrik\Rfc9421\RequestSigner;
use Filefabrik\Rfc9421\SigningComponents;
use Filefabrik\Rfc9421\SigningConfiguration;
use Filefabrik\Rfc9421\VerifyRequest;
use Filefabrik\Rfc9421\VerifyRequestPrepare;
use GuzzleHttp\Psr7\Request;
use JsonException;
use PHPUnit\Framework\Attributes\CoversClass;
use Psr\Log\NullLogger;

/**
 * work with newer Format testing it works without deeper coverage
 */
#[CoversClass(HttpSignature::class)]
final class HttpSignatureRfc9421 extends InternalTestCase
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
        require dirname(__DIR__, 3).'/vendor/filefabrik/rfc9421/src/register-openssl-signing-verify.php';

        new Server([
            'logger' => [
                'driver' => NullLogger::class,
            ],
            'cache'  => [
                'enabled' => false,
            ],
        ]);

        $payload = json_encode([], JSON_THROW_ON_ERROR);

        /* ------------------------------------------------------------------
         | Prepare signature
         | ------------------------------------------------------------------ */
        $date = gmdate('D, d M Y H:i:s T', time());
        $host = 'localhost';
        $path = '/my-path?q=ok';
        $pem  = PemLoader::getDistantPrivatePem();

        /* ------------------------------------------------------------------
         | Prepare request
         | ------------------------------------------------------------------ */

        $request = new Request('POST', 'http://localhost:8000'.$path, [], $payload);

        $request = $request->withHeader('accept', 'application/activity+json')
                           ->withHeader('host', $host)
                           ->withHeader('date', $date)
        ;

        $components = new SigningComponents()->sign(DerivedComponentEnum::authority);

        $signingConfiguration = new SigningConfiguration($components)
            ->withContentDigest('sha256')
            ->setSigningAlgorithm(SigningEnum::rsa_v_1_5_sha_256)
            ->setKeyid('http://localhost:8001/accounts/bob#main-key')
            ->setPrivatePem($pem)
        ;

        $signer  = new RequestSigner($request, $signingConfiguration);
        $request = $signer->sign();

        $publicPem = PemLoader::getDistantPublicPem();
        $prepare   = new VerifyRequestPrepare($request, new SigningConfiguration()->setPublicPem($publicPem));
        $prepare->prepareVerification();

        $verifier = new VerifyRequest($prepare);

        // Assert verify method returns true
        self::assertTrue($verifier->verifying());
    }

}
