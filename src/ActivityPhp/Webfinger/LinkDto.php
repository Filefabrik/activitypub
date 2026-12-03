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
        // https://www.rfc-editor.org/info/rfc7033/#section-10.3
        private(set) null|string $template = null,
    ) {
    }

    /**
     * @param array{rel?: non-falsy-string, type?: non-falsy-string, href?: non-falsy-string, titles?:array, properties?:array}|string[] $data
     *
     * @return self
     */
    public static function fromArray(array $data): self
    {
        if (isset($data['rel'])) {
            if (array_key_exists('properties', $data)) {
                // todo properties setter, for now we do not need this
                $data['properties'] = new Properties();
            }
            if (array_key_exists('titles', $data)) {
                // todo properties setter, for now we do not need this
                $data['titles'] = new Titles();
            }

            return new self(...$data);
        }

        throw new RuntimeException(
            "WebFinger links object must contain 'rel' property",
        );
    }

    /**
     * @return array{rel: non-falsy-string, type?: non-falsy-string, href?: non-falsy-string, titles?:\ActivityPhp\Webfinger\Titles, properties?:\ActivityPhp\Webfinger\Properties}
     */
    public function toArray(): array
    {
        return array_filter(get_object_vars($this), function ($value) {
            return null !== $value;
        });
    }
}
