<?php

declare(strict_types=1);

namespace ActivityPhp\Rfc9421Helper;

use Nyholm\Psr7\Factory\Psr17Factory;
use Psr\Http\Message\RequestInterface;
use Symfony\Bridge\PsrHttpMessage\Factory\PsrHttpFactory;
use Symfony\Component\HttpFoundation\Request;

final class RequestTransform
{
    public static function transform(Request|RequestInterface $symfonyRequest): RequestInterface
    {
        if ($symfonyRequest instanceof Request) {
            $psr17Factory   = new Psr17Factory();
            $psrHttpFactory = new PsrHttpFactory($psr17Factory, $psr17Factory, $psr17Factory, $psr17Factory);

            return $psrHttpFactory->createRequest($symfonyRequest);
        }

        return $symfonyRequest;
    }
}
