<?php declare(strict_types=1);

namespace ActivityPhp\Webfinger;

use ActivityPhp\Exceptions\WebfingerException;

final class Aliases
{
    private function __construct(private(set) array $aliases)
    {
    }

    /**
     * @throws \ActivityPhp\Exceptions\WebfingerException
     */
    public static function fromArray(array $data): self
    {
        $datas = [];
        foreach ($data as $value) {
            if (is_string($value)) {
                $datas[] = $value;
            } else {
                throw new WebfingerException('Value must be a string');
            }
        }

        return new self($datas);
    }

    public function toArray(): array
    {
        return $this->aliases;
    }
}
