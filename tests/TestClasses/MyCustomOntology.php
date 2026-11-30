<?php

namespace ActivityPhpTest\TestClasses;

use ActivityPhp\Type\OntologyBase;

final class MyCustomOntology extends OntologyBase
{
    /**
     * A definition of custom's ontology to overload Activity
     * Streams vocabulary.
     *
     * @var array<string, array<int, string>>
     */
    protected static array $definitions = [
        'Person|Group' => ['myOntologyField', 'myOntologyField3'],
    ];
}
