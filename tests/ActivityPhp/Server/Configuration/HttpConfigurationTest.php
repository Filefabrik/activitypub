<?php

declare(strict_types=1);

namespace ActivityPhpTest\Server\Configuration;

use ActivityPhp\Server\Configuration;
use ActivityPhp\Server\Configuration\HttpConfiguration;
use Exception;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

#[CoversClass(HttpConfiguration::class)]
class HttpConfigurationTest extends TestCase
{
    /**
     * Scenarios which throw an Exception
     */
    public static function getFailingInstanceScenarios(): array
    {
        # data
        return [
            [[['http']]], # Key is an array
            [['https' => 'bob']], # property does not exist
            [['http' => 'bob']], # property must have an array as value
        ];
    }

    #[DataProvider('getFailingInstanceScenarios')]
    public function testFailingInstanceScenarios(array $data): void
    {
        $this->expectException(Exception::class);

        $config = new Configuration();
        $config->dispatchParameters($data);
    }

    /**
     * Check a call of getConfig() with a non-existing parameter
     * throws an Exception
     */
    public function testFailingOnNonExistingParameter(): void
    {
        $this->expectException(Exception::class);

        $config = new Configuration();

        $config->getConfig('https');
    }
}
