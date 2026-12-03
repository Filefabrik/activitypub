<?php declare(strict_types=1);

namespace ActivityPhp\Webfinger;

use RuntimeException;

final readonly class Titles
{

    private function __construct(private(set) array $titles = [])
    {
    }

    public static function fromArray(array $titles): self
    {
        $datas = [];
        foreach ($titles as $title) {
            if (is_array($title)) {
                $title = TitleDto::fromArray($title);
            }
            if ($title instanceof TitleDto) {
                $datas[] = $title;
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
        foreach ($this->titles as $title) {
            $datas[] = $title->toArray();
        }

        return $datas;
    }

    public function getTitles(): array
    {
        return $this->titles;
    }
}
