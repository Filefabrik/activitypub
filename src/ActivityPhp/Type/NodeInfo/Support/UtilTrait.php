<?php declare(strict_types=1);

namespace ActivityPhp\Type\NodeInfo\Support;

trait UtilTrait
{
    public static function fromArray(array $data): self
    {
        $namedData = array_filter($data, function ($name) {
            return property_exists(self::class, $name);
        }, ARRAY_FILTER_USE_KEY);

        return new self(...$namedData);
    }
}
