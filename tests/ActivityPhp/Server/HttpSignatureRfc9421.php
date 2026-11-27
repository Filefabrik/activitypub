<?php

declare(strict_types=1);

namespace ActivityPhpTest\Server;

use ActivityPhp\Server;
use ActivityPhp\Server\Http\HttpSignature;
use ActivityPhpTest\Helpers\InternalTestCase;
use ActivityPhpTest\Helpers\PemLoader;
use Filefabrik\Rfc9421\Enums\DerivedComponentEnum;
use Filefabrik\Rfc9421\RequestSigner;
use Filefabrik\Rfc9421\SigningComponents;
use Filefabrik\Rfc9421\SigningConfiguration;
use GuzzleHttp\Psr7\Request;
use phpseclib3\Crypt\PublicKeyLoader;
use PHPUnit\Framework\Attributes\CoversClass;
use Psr\Log\NullLogger;

/**
 * work with newer Format
 */
#[CoversClass(HttpSignature::class)]
final class HttpSignatureRfc9421 extends InternalTestCase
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

        $payload = json_encode([], JSON_THROW_ON_ERROR);

        /* ------------------------------------------------------------------
         | Prepare signature
         | ------------------------------------------------------------------ */
        $date = gmdate('D, d M Y H:i:s T', time());
        $host = 'localhost';
        $path = '/my-path?q=ok';

        $rsa = PublicKeyLoader::loadPrivateKey(PemLoader::getDistantPrivatePem())
                              ->withHash('sha256')
        ;

        /* ------------------------------------------------------------------
         | Prepare request
         | ------------------------------------------------------------------ */

        $request = new Request('POST', 'http://localhost:8000'.$path, [], $payload);

        $request = $request->withHeader('accept', 'application/activity+json')
                           ->withHeader('host', $host)
                           ->withHeader('date', $date)
        ;

        $components = new SigningComponents()->sign(DerivedComponentEnum::authority);

        $signingConfiguration = new SigningConfiguration($components)->withContentDigest('sha256')
                                                                     ->setKeyid(
                                                                         'http://localhost:8001/accounts/bob#main-key',
                                                                     )
                                                                     ->setPrivatePem($rsa)
        ;

        $httpSignature = new HttpSignature($server);

        $signer  = new RequestSigner($request, $signingConfiguration);
        $request = $signer->sign();

        // Assert verify method returns true
        self::assertTrue($httpSignature->verify($request));
    }

}
