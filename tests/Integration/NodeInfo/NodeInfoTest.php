<?php

declare(strict_types=1);

namespace ActivityPhpTest\Integration\NodeInfo;

use ActivityPhp\NodeInfo\NodeInfo;
use JsonException;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\TestCase;

#[CoversClass(NodeInfo::class)]
final class NodeInfoTest extends TestCase
{
    /**
     * @throws \Psr\Http\Client\ClientExceptionInterface
     * @throws JsonException
     */
    public function testCall(): void
    {
        $content = new NodeInfo()->fetch('https://phpc.social/');
        self::assertSame('https://phpc.social/nodeinfo/2.0', $content);
    }

    /**
     * @throws \Psr\Http\Client\ClientExceptionInterface
     * @throws JsonException
     */
    public function testFetch(): void
    {
        $data = new NodeInfo()->getData('https://phpc.social/');
        // todo validate url
        self::assertSame('mastodon', $data->software->name);
    }
}
