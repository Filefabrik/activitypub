<?php

declare(strict_types=1);

namespace ActivityPhp\Webfinger;

final readonly class Links
{
    /**
     * @param array{}|\ActivityPhp\Webfinger\LinkDto[] $links
     */
    private function __construct(private array $links = [])
    {
    }

    public static function fromArray(array $links): self
    {
        $datas = [];
        foreach ($links as $link) {
            if (is_array($link)) {
                $link = new LinkDto(...$link);
            }
            if ($link instanceof LinkDto) {
                $datas[] = $link;
            }
            // todo error
        }

        return new self($datas);
    }

    /**
     * @return array{}|\ActivityPhp\Webfinger\LinkDto[]
     */
    public function getLinks(): array
    {
        return $this->links;
    }

    public function toArray(): array
    {
        $datas = [];
        foreach ($this->links as $link) {
            $datas[] = $link->toArray();
        }

        return $datas;
    }
}
