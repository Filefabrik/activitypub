<?php

declare(strict_types=1);

namespace ActivityPhp\Type\NodeInfo;

use ActivityPhp\Type\NodeInfo\Support\UtilTrait;

final readonly class Software
{
    use UtilTrait;

    public function __construct(private(set) ?string $name = null, private(set) ?string $version = null)
    {
    }

}
