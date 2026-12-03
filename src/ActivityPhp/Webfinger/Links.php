<?php

declare(strict_types=1);

namespace ActivityPhp\Webfinger;

use ActivityPhp\Exceptions\WebfingerException;

final readonly class Links
{
    /**
     * @param array{}|\ActivityPhp\Webfinger\LinkDto[] $links
     */
    private function __construct(private array $links = [])
    {
    }

    /**
     * @throws \ActivityPhp\Exceptions\WebfingerException
     */
    public static function fromArray(array $links): self
    {
        $datas = [];
        foreach ($links as $link) {
            if (is_array($link)) {
                $link = LinkDto::fromArray($link);
            }
            if ($link instanceof LinkDto) {
                $datas[] = $link;
            } else {
                throw new WebfingerException(
                    'WebFinger links must be an array of objects',
                );
            }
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

    /**
     * @return array<int,array<string>>
     */
    public function toArray(): array
    {
        $datas = [];
        foreach ($this->links as $link) {
            $datas[] = $link->toArray();
        }

        return $datas;
    }
}
