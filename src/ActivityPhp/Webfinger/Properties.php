<?php declare(strict_types=1);

namespace ActivityPhp\Webfinger;

use RuntimeException;

final class Properties
{
    private function __construct(private(set) readonly array $properties = [])
    {
    }

    public static function fromArray(array $properties): self
    {
        $datas = [];
        foreach ($properties as $property) {
            if (is_array($property)) {
                $property = PropertyDto::fromArray($property);
            }
            if ($property instanceof PropertyDto) {
                $datas[] = $property;
            } else {
                throw new RuntimeException(
                    'WebFinger Titles must be an array of objects',
                );
            }
        }

        return new self($datas);
    }

    public function toArray(): array
    {
        $datas = [];
        foreach ($this->properties as $title) {
            $datas[] = $title->toArray();
        }

        return $datas;
    }

    public function getProperties(): array
    {
        return $this->properties;
    }
}
