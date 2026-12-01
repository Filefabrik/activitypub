<?php

declare(strict_types=1);

namespace ActivityPhp\NodeInfo;

use ActivityPhp\Type\NodeInfo\NodeInfoData;
use ActivityPhp\Type\NodeInfo\NodeInfoDataObject;
use GuzzleHttp\Client;
use GuzzleHttp\Psr7\Request;
use JsonException;

final class NodeInfo
{
    /**
     * Where the XML is located remote
     *
     */
    public static string $nodeInfoUrlPath = '.well-known/nodeinfo';

    /**
     * @throws \Psr\Http\Client\ClientExceptionInterface
     * @throws \JsonException
     */
    public function getData(string $host): NodeInfoDataObject
    {
        return NodeInfoDataObject::fromArray($this->fetchData($this->fetch($host)));
    }

    /**
     * @throws \Psr\Http\Client\ClientExceptionInterface
     * @throws \JsonException
     */
    public function fetchData($url)
    {
        $request = new Request('GET', $url);
        $client  = new Client();

        $response = $client->sendRequest($request);

        if (200 !== $response->getStatusCode()) {
            // todo log error
            return null;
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
    public function fetch(string $host): ?string
    {
        $request = new Request('GET', $host.self::$nodeInfoUrlPath);
        $client  = new Client();

        $response = $client->sendRequest($request);

        if (200 !== $response->getStatusCode()) {
            // todo log error
            return null;
        }

        /**
         * where to find the NodeInfo of the AP Host
         */
        // if null or wrong node is not callable

        $b            = (string)$response->getBody();
        $jsonBody     = json_decode($b, true, 512, JSON_THROW_ON_ERROR);
        $nodeInfoData = NodeInfoData::fromArray($jsonBody);

        return $nodeInfoData->getFirst()?->href;
    }

}
