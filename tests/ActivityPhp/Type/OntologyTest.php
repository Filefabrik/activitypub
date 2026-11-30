<?php

namespace ActivityPhpTest\Type;

use ActivityPhp\Type;
use ActivityPhp\Type\Ontology;
use ActivityPhpTest\Helpers\InternalTestCase;
use ActivityPhpTest\Helpers\TestClasses\MyNotwellDefinedOntology;
use ActivityPhpTest\TestClasses\MyCustomOntology;
use Exception;
use PHPUnit\Framework\Attributes\CoversNothing;

#[CoversNothing()]
final class OntologyTest extends InternalTestCase
{

    /**
     * Add a new ontology
     *
     * @throws Exception
     */
    public function testAddNewOne(): void
    {
        Ontology::clear();

        // Add and load this dialect
        Ontology::add('custom-ontology', MyCustomOntology::class);

        // Set this dialect property for one type
        $type = Type::create('Person', ['myOntologyField' => 1]);

        self::assertEquals(
            1,
            $type->myOntologyField,
        );

        $type = Type::create('Group', ['myOntologyField3' => 4]);

        self::assertEquals(
            4,
            $type->myOntologyField3,
        );
        /*   // will not work because
           $type = Type::create('Service', ['myOntologyField3' => 4]);

           self::assertEquals(
               4,
               $type->myOntologyField3,
           );*/
        Ontology::clear();
    }

    /**
     * Should throw an Exception when ontology name is not allowed
     */
    public function testNotAllowedOntologyName(): void
    {
        $this->expectException(Exception::class);

        Ontology::clear();

        $ontology = 'MyClass';

        // Add and load this dialect
        Ontology::add('*', $ontology);
    }

    /**
     * Should throw an Exception when ontology class does not exist
     */
    public function testNotExistingOntology(): void
    {
        $this->expectException(Exception::class);

        Ontology::clear();

        $ontology = 'MyClass';

        // Add and load this dialect
        Ontology::add('cus-ontology', $ontology);
    }

    /**
     * Should throw an Exception when ontology cdoes not implement
     * its interface
     */
    public function testNotWellDefinedOntology(): void
    {
        $this->expectException(Exception::class);

        Ontology::clear();

        // Add and load this dialect
        Ontology::add('cus-ontology', MyNotwellDefinedOntology::class);
    }
}
