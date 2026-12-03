<?php

declare(strict_types=1);

namespace ActivityPhp;

use ActivityPhp\Type\Ontology\Mastodon;
use ActivityPhp\Type\Ontology\MastodonExtended;
use ActivityPhp\Utils\JsonDecode;
use ActivityPhpTest\Helpers\ExampleLoader;
use PHPUnit\Framework\TestCase;
use Psr\Log\NullLogger;
use RuntimeException;

final class SystemTest extends TestCase
{
    /**
     * @throws \ActivityPhp\Exceptions\ValueExceptionActivityPub
     * @throws \JsonException
     * @throws \Exception
     */
    public function testSystem(): void
    {
        /**
         * Example with ontologies for specific remote dialect
         */
        $ontologies = [];
        $ontologies += [
            'mastodon-ontology'          => Mastodon::class,
            'mastodon-extended-ontology' => MastodonExtended::class,
        ];

        new Server([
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

        $content = JsonDecode::toArray(ExampleLoader::messageJson('filefabrik-user'));

        if (0 === count($content) || !isset($content['type'])) {
            throw new RuntimeException('Actor fetching failed');
        }

        $actor = Type::createActor($content['type'], $content);

        self::assertSame('https://phpc.social/users/filefabrik', $actor->id);
    }

}
