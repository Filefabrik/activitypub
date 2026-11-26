<?php

namespace ActivityPhpTest\Server;

use ActivityPhp\Server;
use ActivityPhp\Type;
use ActivityPhp\Type\Ontology;
use Exception;
use PHPUnit\Framework\TestCase;
use Psr\Log\NullLogger;

/*
 * These scenarios are around ontologies loading
 */
final class ServerOntologyTest extends TestCase
{
    /**
     * Check that an ontology can be defined from server configuration
     *
     * @throws \Exception
     * @throws \Exception
     */
    public function testOntologyServerLoading(): void
    {
        $ontologies = [
            'peertube',
        ];

        $server = new Server([
            'ontologies' => $ontologies,
            'logger'     => [
                'driver' => NullLogger::class,
            ],
            'cache'      => [
                'enabled' => false,
            ],
        ]);

        $person = Type::create('Person', ['playlists' => 'bob']);

        self::assertEquals(
            'bob',
            $person->getPlaylists(),
        );

        Ontology::clear();
    }

    /**
     * Add a new ontology
     *
     * @throws \Exception
     * @throws \Exception
     */
    public function testAddCustomOntology(): void
    {
        // because of phpstan bug

        $ontologies = [
            'custom-ontology' => \ActivityPhpTest\MyCustomOntology::class,
        ];

        new Server([
            'ontologies' => $ontologies,
            'logger'     => [
                'driver' => NullLogger::class,
            ],
            'cache'      => [
                'enabled' => false,
            ],
        ]);

        $person = Type::create('Person', ['myOntologyField' => 'bob']);

        self::assertEquals(
            'bob',
            $person->myOntologyField,
        );

        Ontology::clear();
    }

    /**
     * Check that an ontology can be defined from server configuration
     *
     * @throws \Exception
     * @throws \Exception
     */
    public function testLoadAllOntologiesServerLoading(): void
    {
        $ontologies = [
            '*',
        ];

        $server = new Server([
            'ontologies' => $ontologies,
            'logger'     => [
                'driver' => NullLogger::class,
            ],
            'cache'      => [
                'enabled' => false,
            ],
        ]);

        $person = Type::create('Person', ['playlists' => 'bob']);

        self::assertEquals(
            'bob',
            $person->getPlaylists(),
        );

        Ontology::clear();
    }

    /**
     * Try to load an undefined ontology
     */
    public function testLoadUndefinedOntologyLoading(): void
    {
        $this->expectException(Exception::class);

        $ontologies = [
            'undefined',
        ];

        new Server([
            'ontologies' => $ontologies,
            'logger'     => [
                'driver' => NullLogger::class,
            ],
            'cache'      => [
                'enabled' => false,
            ],
        ]);
    }
}
