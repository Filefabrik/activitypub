<?php

declare(strict_types=1);

namespace ActivityPhp\Type\NodeInfo;

/**
 * stupid and simply kind of dto
 */
final readonly class NodeInfoDataObject
{
    public function __construct(
        private(set) ?Software $software = null,
        private(set) ?Metadata $metadata = null,
        private(set) ?Protocols $protocols = null,
    ) {
    }

    public static function fromArray(array $data): self
    {
        $setter = [];
        foreach ($data as $key => $value) {
            match ($key) {
                'software'  => $setter['software'] = Software::fromArray($value),
                'metadata'  => $setter['metadata'] = Metadata::fromArray($value),
                'protocols' => $setter['protocols'] = Protocols::asArray($value),
                default     => null
            };
        }

        return new self(...$setter);
    }

}
