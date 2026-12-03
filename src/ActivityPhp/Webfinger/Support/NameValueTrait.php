<?php declare(strict_types=1);

namespace ActivityPhp\Webfinger;

trait NameValueTrait
{
    public function __construct(private(set) string $name, private(set) string $value)
    {
    }

    public static function fromArray(array $data): self
    {
        return new self($data['name'], $data['value']);
    }

    public function toArray(): array
    {
        return [$this->name => $this->value];
    }
}
