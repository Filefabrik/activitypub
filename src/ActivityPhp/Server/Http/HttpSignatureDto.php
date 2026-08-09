<?php

declare(strict_types=1);

namespace ActivityPhp\Server\Http;

final readonly class HttpSignatureDto
{
    public function __construct(
        public private(set) string $keyId,
        public private(set) string $signature,
        public private(set) string $algorithm = '',
        public private(set) string $headers = '',
    ) {
    }

    public static function fromArray(array $data): HttpSignatureDto
    {
        return new self(...$data);
    }
}
