<?php declare(strict_types=1);

namespace ActivityPhpTest\Helpers\TestClasses;

abstract class MyNotwellDefinedOntology
{
    /**
     * A definition of custom's ontology to overload Activity
     * Streams vocabulary.
     *
     * @var array
     */
    protected static $definitions = [
        'Person|Group' => ['myOntologyField'],
    ];
}
