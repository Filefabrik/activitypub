<?php declare(strict_types=1);

namespace ActivityPhp\Webfinger;

final readonly class LinkDto
{
    public function __construct(
        private(set) string $rel,
        private(set) ?string $type = null,
        private(set) ?string $href = null,
        private(set) ?Titles $titles = null,
        private(set) ?Properties $properties = null,
    ) {
    }

    public function toArray(): array
    {
        return array_filter(get_object_vars($this), function ($value) {
            return null !== $value;
        });
    }
}
