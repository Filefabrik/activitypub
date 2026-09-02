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
use Psr\Log\LoggerInterface;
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

    public private(set) ?HttpSignatureDto $httpSignatureDto = null;

    /**
     * Inject a server instance
     */
    public function __construct(
        public protected(set) ?Server $server = null,
        public private(set) ?LoggerInterface $logger = null {
            get => $this->logger ??= $this->server->logger();
        },
        /**
         * While setting the PublicKeyPem from the Distant user-Profile, we do not need to call the actor from the distant profile
         *
         * @var string|null
         */
        public private(set) ?string $publicKeyPem = null,
    ) {
    }

    public function boot(Request $request): ?HttpSignatureDto
    {
        $httpSignatureDto = $this->headerSignatureDto($request);
        if (!$httpSignatureDto) {
            return $this->httpSignatureDto = null;
        }

        return $this->httpSignatureDto = $httpSignatureDto;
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
        /**
         * first we extract the header signature
         */
        $httpSignatureDto = $this->boot($request);
        if (!$httpSignatureDto) {
            return false;
        }
        $this->logger
            ->debug('Signature', [$httpSignatureDto->signature])
        ;
        /**
         * if pem directly set, maybe from run a Test use the pem
         */
        if (!$this->publicKeyPem) {
            // otherwise take the distant user from the header signature
            // Build a server-oriented actor
            // Fetch the public key linked from keyId
            $actor = $this->server->actor($httpSignatureDto->keyId);

            $this->publicKeyPem = $actor->getPublicKeyPem();
        }

        $this->logger->debug('publicKeyPem', [$this->publicKeyPem]);

        // Create a comparison string from the plaintext headers we got
        // in the same order as was given in the signature header,
        $recompiledHeaderString = $this->recompileHeaderData($httpSignatureDto->headers, $request);

        // Verify that string using the public key and the original
        // signature.
        $rsa = PublicKeyLoader::loadPublicKey($this->publicKeyPem)
                              ->withHash('sha256')
        ;

        return $rsa->verify($recompiledHeaderString, base64_decode($httpSignatureDto->signature, true));
    }

    /**
     * @param Request $request
     *
     * @return HttpSignatureDto|null
     */
    public function headerSignatureDto(Request $request): ?HttpSignatureDto
    {
        // Read the Signature header,
        $requestHeaderSignature = $request->headers->get('signature');

        if (!$requestHeaderSignature) {
            $this->logger->info(
                'Signature header not found',
                [$request->headers->all()],
            );

            return null;
        }

        // Split it into its parts (keyId, headers and signature)
        $parts = $this->splitSignature($requestHeaderSignature);
        if (!count($parts)) {
            return null;
        }

        return HttpSignatureDto::fromArray($parts);
    }

    /**
     * Split HTTP signature into its parts (keyId, headers and signature)
     */
    public function splitSignature(string $signature): array
    {
        if (!preg_match(self::SIGNATURE_PATTERN, $signature, $matches)) {
            $this->logger->info(
                'Signature pattern failed',
                [$signature],
            );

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

    public function recompileHeaderData(string $headerString, Request $request): string
    {
        return $headerString
                |> trim(...)
                |> (fn($x) => explode(' ', $x))
                |> (fn($x) => $this->getPlainText($x, $request));
    }

    /**
     * Get plain text that has been originally signed
     *
     * @param string[] $headers HTTP header keys
     * @param Request  $request
     *
     * @return string
     */
    private function getPlainText(array $headers, Request $request): string
    {
        $strings = [
            sprintf(
                '(request-target) %s %s%s',
                strtolower($request->getMethod()),
                $request->getPathInfo(),
                $request->getQueryString() ? '?'.$request->getQueryString() : '',
            ),
        ];

        foreach ($headers as $key) {
            if ($request->headers->has($key)) {
                $strings[] = "$key: ".$request->headers->get($key);
            }
        }

        return implode("\n", $strings);
    }
}
