<?php

declare(strict_types=1);

namespace ActivityPhpTest\Server;

use ActivityPhp\Server;
use ActivityPhp\Server\Http\HttpSignature;
use Filefabrik\Rfc9421\Enums\DerivedComponentEnum;
use Filefabrik\Rfc9421\RequestSigner;
use Filefabrik\Rfc9421\SigningComponents;
use Filefabrik\Rfc9421\SigningConfiguration;
use GuzzleHttp\Psr7\Request;
use phpseclib3\Crypt\PublicKeyLoader;
use PHPUnit\Framework\TestCase;
use Psr\Log\NullLogger;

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
        $this->assertTrue(
            $httpSignature->verify($request),
        );
    }

}
