<?php

declare(strict_types=1);
/*
 * This file is part of the ActivityPhp package.
 *
 * Copyright (c) landrok at github.com/landrok
 *
 * For the full copyright and license information, please see
 * <https://github.com/landrok/activitypub/blob/master/LICENSE>.
 */

namespace ActivityPhp\Server\Http;

use ActivityPhp\Server;
use phpseclib3\Crypt\PublicKeyLoader;
use Psr\Http\Message\RequestInterface;

/**
 * HTTP signatures tool
 */
final class HttpSignature
{
    public const string SIGNATURE_PATTERN = '/^
        keyId="(?P<keyId>
            (https?:\/\/[\w\-\.]+[\w]+)
            (:[\d]+)?
            ([\w\-\.#\/@]+)
        )",
        (algorithm="(?P<algorithm>[\w\s-]+)",)?
        (headers="\(request-target\) (?P<headers>[\w\s-]+)",)?
        signature="(?P<signature>[\w+\/]+={0,2})"
    /x';

    /**
     * Allowed keys when splitting signature
     *
     * @var array{'keyId', 'algorithm', 'headers', 'signature'}
     */
    private static array $allowedKeys = [
        'keyId',
        'algorithm', // optional
        'headers',   // optional
        'signature',
    ];

    /**
     * Inject a server instance
     */
    public function __construct(private(set) readonly Server $server)
    {
    }

    /**
     * Verify an incoming message based upon its HTTP signature
     *
     *
     * @throws \GuzzleHttp\Exception\GuzzleException
     * @throws \Psr\Cache\InvalidArgumentException
     * @return bool                                  True if signature has been verified. Otherwise false
     */
    public function verify(RequestInterface $request): bool
    {
        // Read the Signature header,
        $signature = $request->getHeaderLine('signature');

        if ('' === $signature) {
            $this->server->logger()
                         ->info(
                             'Signature header not found',
                             [$request->getHeaders()],
                         )
            ;

            return false;
        }

        // Split it into its parts (keyId, headers and signature)
        $parts = $this->splitSignature($signature);
        if (0 === count($parts)) {
            return false;
        }

        extract($parts);

        $this->server->logger()
                     ->debug('Signature', [$signature])
        ;

        if (null === $keyId || '' === $keyId) {
            $this->server->logger()
                         ->error('Missing KeyId in Request')
            ;

            return false;
        }
        // Build a server-oriented actor
        // Fetch the public key linked from keyId
        $actor        = $this->server->actor($keyId);
        $publicKeyPem = $actor->getPublicKeyPem();

        $this->server->logger()
                     ->debug('publicKeyPem', [$publicKeyPem])
        ;

        // Create a comparison string from the plaintext headers we got
        // in the same order as was given in the signature header,
        $data = $this->getPlainText(
            explode(' ', trim($headers)),
            $request,
        );

        // Verify that string using the public key and the original
        // signature.
        $rsa = PublicKeyLoader::loadPublicKey($publicKeyPem)
                              ->withHash('sha256')
        ;

        return $rsa->verify($data, base64_decode($signature, true));
    }

    /**
     * Split HTTP signature into its parts (keyId, headers and signature)
     */
    public function splitSignature(string $signature): array
    {
        if (false === preg_match(self::SIGNATURE_PATTERN, $signature, $matches)) {
            $this->server->logger()
                         ->info(
                             'Signature pattern failed',
                             [$signature],
                         )
            ;

            return [];
        }

        // Headers are optional
        if (!isset($matches['headers']) || '' === $matches['headers']) {
            $matches['headers'] = 'date';
        }

        return array_filter(
            $matches,
            fn ($key): bool => !is_int($key) && in_array($key, self::$allowedKeys, true),
            ARRAY_FILTER_USE_KEY,
        );
    }

    /**
     * Get plain text that has been originally signed
     *
     * @param array $headers HTTP header keys
     */
    private function getPlainText(array $headers, RequestInterface $request): string
    {
        $strings   = [];
        $strings[] = sprintf(
            '(request-target) %s %s%s',
            strtolower($request->getMethod()),
            $request->getUri()
                    ->getPath(),
            $request->getUri()
                    ->getQuery()
                ?
                '?'.$request->getUri()
                            ->getQuery() : '',
        );

        foreach ($headers as $key) {
            if ($request->hasHeader($key)) {
                $strings[] = "$key: ".$request->getHeaderLine($key);
            }
        }

        return implode("\n", $strings);
    }
}
