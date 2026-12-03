<?php declare(strict_types=1);

namespace ActivityPhp\Webfinger;

use RuntimeException;

final readonly class LinkDto
{
    private function __construct(
        private(set) string $rel,
        private(set) ?string $type = null,
        private(set) ?string $href = null,
        private(set) ?Titles $titles = null,
        private(set) ?Properties $properties = null,
    ) {
    }

    public static function fromArray(array $data): LinkDto
    {
        if (isset($data['rel'])) {
            return new self(...$data);
        }

        throw new RuntimeException(
            "WebFinger links object must contain 'rel' property",
        );
    }

    public function toArray(): array
    {
        return array_filter(get_object_vars($this), function ($value) {
            return null !== $value;
        });
    }
}
