<?php declare(strict_types=1);

namespace ActivityPhp\Type\NodeInfo;

use ActivityPhp\Type\NodeInfo\Support\UtilTrait;

final class Metadata
{
    use UtilTrait;

    public function __construct(
        private(set) readonly ?string $nodeDescription = null,
        private(set) readonly ?string $nodeName = null,
    ) {
    }
}
