<?php declare(strict_types=1);

namespace ActivityPhp\Type\NodeInfo;

use ActivityPhp\Type\NodeInfo\Support\UtilTrait;

final class NodeInfoLink
{
    use UtilTrait;

    public function __construct(private(set) readonly ?string $href = null, private(set) readonly ?string $rel = null)
    {
    }

}
