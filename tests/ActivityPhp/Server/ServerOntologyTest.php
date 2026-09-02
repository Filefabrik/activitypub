<?php

namespace ActivityPhpTest\Server;

use ActivityPhp\Server;
use ActivityPhp\Type;
use ActivityPhp\Type\Ontology;
use Exception;
use PHPUnit\Framework\TestCase;

/*
 * These scenarios are around ontologies loading
 */
final class ServerOntologyTest extends TestCase
{
    /**
     * Check that an ontology can be defined from server configuration
     */
    public function testOntologyServerLoading()
    {
        $ontologies = [
            'peertube',
        ];

        $server = new Server([
            'ontologies' => $ontologies,
            'logger'     => [
                'driver' => '\Psr\Log\NullLogger',
            ],
            'cache'      => [
                'enabled' => false,
            ],
        ]);

        $person = Type::create('Person', ['playlists' => 'bob']);

        $this->assertEquals(
            'bob',
            $person->getPlaylists(),
        );

        Ontology::clear();
    }

    /**
     * Add a new ontology
     */
    public function testAddCustomOntology()
    {
        // because of phpstan bug

        $ontologies = [
            'custom-ontology' => \ActivityPhpTest\MyCustomOntology::class,
        ];

        new Server([
            'ontologies' => $ontologies,
            'logger'     => [
                'driver' => '\Psr\Log\NullLogger',
            ],
            'cache'      => [
                'enabled' => false,
            ],
        ]);

        $person = Type::create('Person', ['myOntologyField' => 'bob']);

        $this->assertEquals(
            'bob',
            $person->myOntologyField,
        );

        Ontology::clear();
    }

    /**
     * Check that an ontology can be defined from server configuration
     */
    public function testLoadAllOntologiesServerLoading()
    {
        $ontologies = [
            '*',
        ];

        $server = new Server([
            'ontologies' => $ontologies,
            'logger'     => [
                'driver' => '\Psr\Log\NullLogger',
            ],
            'cache'      => [
                'enabled' => false,
            ],
        ]);

        $person = Type::create('Person', ['playlists' => 'bob']);

        $this->assertEquals(
            'bob',
            $person->getPlaylists(),
        );

        Ontology::clear();
    }

    /**
     * Try to load an undefined ontology
     */
    public function testLoadUndefinedOntologyLoading()
    {
        $this->expectException(Exception::class);

        $ontologies = [
            'undefined',
        ];

        $server = new Server([
            'ontologies' => $ontologies,
            'logger'     => [
                'driver' => '\Psr\Log\NullLogger',
            ],
            'cache'      => [
                'enabled' => false,
            ],
        ]);
    }
}
