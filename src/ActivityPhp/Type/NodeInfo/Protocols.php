<?php declare(strict_types=1);

namespace ActivityPhp\Type\NodeInfo;

final readonly class Protocols
{

    public function __construct(private(set) ?array $protocols = null)
    {
    }

    public static function asArray(?array $array): self
    {
        // todo validate
        return new self(...['protocols' => $array]);
    }
}
