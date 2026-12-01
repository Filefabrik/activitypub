<?php

declare(strict_types=1);

namespace ActivityPhpTest\Server\Configuration;

use ActivityPhp\Server\Configuration;
use ActivityPhp\Server\Configuration\HttpConfiguration;
use ActivityPhpTest\Helpers\InternalTestCase;
use Exception;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\DataProvider;

#[CoversClass(HttpConfiguration::class)]
class HttpConfigurationTest extends InternalTestCase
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

    /**
     * @throws \ActivityPhp\Exceptions\ConfigurationException
     * @throws \JsonException
     */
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
     *
     * @throws \ActivityPhp\Exceptions\ConfigurationException
     */
    public function testFailingOnNonExistingParameter(): void
    {
        $this->expectException(Exception::class);

        $config = new Configuration();

        $config->getConfig('https');
    }
}
