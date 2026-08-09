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
use Symfony\Component\HttpFoundation\Request;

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
     * @var string[]
     */
    private array $allowedKeys = [
        'keyId',
        'algorithm', // optional
        'headers',   // optional
        'signature',
    ];

    /**
     * Inject a server instance
     */
    public function __construct(public protected(set) Server $server)
    {
    }

    /**
     * Verify an incoming message based upon its HTTP signature
     *
     * @param Request $request
     *
     * @return bool True if signature has been verified. Otherwise false
     */
    public function verify(Request $request): bool
    {
        // Read the Signature header,
        $requestHeaderSignature = $request->headers->get('signature');

        if (!$requestHeaderSignature) {
            $this->server->logger()
                         ->info(
                             'Signature header not found',
                             [$request->headers->all()],
                         )
            ;

            return false;
        }

        // Split it into its parts (keyId, headers and signature)
        $parts = $this->splitSignature($requestHeaderSignature);
        if (!count($parts)) {
            return false;
        }

        $httpSignatureDto = HttpSignatureDto::fromArray($parts);

        //  [$algorithm, $headers, $keyId, $signature] = $parts;
        // todo remove extract
        //extract($parts);

        $this->server->logger()
                     ->debug('Signature', [$httpSignatureDto->signature])
        ;

        // Build a server-oriented actor
        // Fetch the public key linked from keyId
        $actor = $this->server->actor($httpSignatureDto->keyId);

        $publicKeyPem = $actor->getPublicKeyPem();

        $this->server->logger()
                     ->debug('publicKeyPem', [$publicKeyPem])
        ;

        // Create a comparison string from the plaintext headers we got
        // in the same order as was given in the signature header,
        $data = $httpSignatureDto->headers
                |> trim(...)
                |> (fn($x) => explode(' ', $x))
                |> (fn($x) => $this->getPlainText($x, $request));

        // Verify that string using the public key and the original
        // signature.
        $rsa = PublicKeyLoader::loadPublicKey($publicKeyPem)
                              ->withHash('sha256')
        ;

        return $rsa->verify($data, base64_decode($httpSignatureDto->signature, true));
    }

    /**
     * Split HTTP signature into its parts (keyId, headers and signature)
     */
    public function splitSignature(string $signature): array
    {
        if (!preg_match(self::SIGNATURE_PATTERN, $signature, $matches)) {
            $this->server->logger()
                         ->info(
                             'Signature pattern failed',
                             [$signature],
                         )
            ;

            return [];
        }

        // Headers are optional
        // empty or not set headers
        if (!($matches['headers'] ?? null) || empty($matches['headers'])) {
            $matches['headers'] = 'date';
        }

        // todo make directly dto because $allowedKeys never changed

        return array_filter($matches, function($key) {
            return !is_int($key) && in_array($key, $this->allowedKeys);
        }, ARRAY_FILTER_USE_KEY);
    }

    /**
     * Get plain text that has been originally signed
     *
     * @param array   $headers HTTP header keys
     * @param Request $request
     *
     * @return string
     */
    private function getPlainText(array $headers, Request $request): string
    {
        $strings   = [];
        $strings[] = sprintf(
            '(request-target) %s %s%s',
            strtolower($request->getMethod()),
            $request->getPathInfo(),
            $request->getQueryString()
                ? '?'.$request->getQueryString() : '',
        );

        foreach ($headers as $key) {
            if ($request->headers->has($key)) {
                $strings[] = "$key: ".$request->headers->get($key);
            }
        }

        return implode("\n", $strings);
    }
}
