<?php

declare(strict_types=1);

namespace ActivityPhpTest\Integration;

use ActivityPhp\NodeInfo\NodeInfo;
use ActivityPhp\Server;
use ActivityPhp\Type\Ontology\Mastodon;
use ActivityPhp\Type\Ontology\MastodonExtended;
use Exception;
use JsonException;
use PHPUnit\Framework\TestCase;
use Psr\Http\Client\ClientExceptionInterface;
use Psr\Log\NullLogger;

final class FilefabrikPPHCSocialTest extends TestCase
{
    /**
     * @throws \GuzzleHttp\Exception\GuzzleException
     * @throws \Psr\Cache\InvalidArgumentException
     * @throws Exception
     */
    public function testWebfinger(): void
    {
        $handle = 'filefabrik@phpc.social';
        #     $handle = 'filefabrik@bizzfed.de';
        //   $n      = new NodeInfo()->getData('https://bizzfed.de/');
        // first test the Server
        // todo cache datas or re-cache if there is an error
        // todo getting the server from the handle
        // todo sending request or response against the server-software can also include the need Signing Mechanism

        try {
            $nodeinfoObject = new NodeInfo()->getData('https://phpc.social/');
        } catch (JsonException|ClientExceptionInterface$e) {
            echo $e->getMessage();

            return;
        }

        /**
         * Example with ontologies for specific remote dialect
         */
        $ontologies = [];

        if ('mastodon' === $nodeinfoObject->software?->name) {
            $ontologies += [
                'mastodon-ontology'          => Mastodon::class,
                'mastodon-extended-ontology' => MastodonExtended::class,
            ];
        }

        $server = new Server([
            'ontologies' => [
                ...$ontologies,
            ],
            'instance'   => [
                'debug' => true,
            ],
            'logger'     => [
                'driver' => NullLogger::class,
            ],
            'cache'      => [
                'enabled' => false,
            ],
        ]);

        $actor = $server->actor($handle);
        $id    = $actor->getActorProperty('id');

        // calls
        $webfinger = $actor->webfinger();
        $id        = $actor->getActorProperty('id');
        self::assertSame('https://phpc.social/users/filefabrik', $id);
    }
}
