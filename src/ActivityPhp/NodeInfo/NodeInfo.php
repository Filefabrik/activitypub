<?php

declare(strict_types=1);

namespace ActivityPhp\NodeInfo;

use ActivityPhp\Type\NodeInfo\NodeInfoData;
use ActivityPhp\Type\NodeInfo\NodeInfoDataObject;
use Exception;
use GuzzleHttp\Client;
use GuzzleHttp\Psr7\Request;
use JsonException;
use Psr\Http\Message\RequestInterface;
use RuntimeException;
use UnexpectedValueException;

/**
 * todo url validator also in NodeInfo classes to validate incoming/requested nodeInfo's
 */
final class NodeInfo
{
    /**
     * Where the XML is located remote
     *
     */
    public static string $nodeInfoUrlPath = '.well-known/nodeinfo';

    /**
     * @throws \Psr\Http\Client\ClientExceptionInterface
     * @throws JsonException
     */
    public function getData(string $host): NodeInfoDataObject
    {
        return NodeInfoDataObject::fromArray($this->fetchData($this->fetch($host)));
    }

    /**
     * @throws \Psr\Http\Client\ClientExceptionInterface
     * @throws JsonException
     */
    public function fetchData(string $url): array
    {
        return $this->sendRequest(new Request('GET', $url));
    }

    /**
     * @throws \Psr\Http\Client\ClientExceptionInterface
     * @throws JsonException
     * @throws Exception
     */
    private function sendRequest(RequestInterface $request)
    {
        $client = new Client();

        $response = $client->sendRequest($request);

        if (200 !== $response->getStatusCode()) {
            // todo log error
            throw new RuntimeException('not successful');
        }

        /**
         * where to find the NodeInfo of the AP Host
         */
        // if null or wrong node is not callable

        $b = (string)$response->getBody();

        return json_decode($b, true, 512, JSON_THROW_ON_ERROR);
    }

    /**
     * Url of the Host
     *
     * @throws JsonException
     * @throws \Psr\Http\Client\ClientExceptionInterface
     */
    public function fetch(string $host): string
    {
        $data         = $this->sendRequest(new Request('GET', $host.self::$nodeInfoUrlPath));
        $nodeInfoData = NodeInfoData::fromArray($data);

        return $nodeInfoData->getFirst()?->href ?? throw new UnexpectedValueException(
            'Can not fetch href from '.$host.self::$nodeInfoUrlPath,
        );
    }
}
