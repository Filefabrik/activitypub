<?php declare(strict_types=1);

namespace ActivityPhp\Type\NodeInfo;

final readonly class NodeInfoData
{
    /**
     * @param array{}|null|array<int,NodeInfoLink> $links
     */
    public function __construct(private(set) ?array $links = null)
    {
    }

    public static function fromArray(array $datas): self
    {
        $objects = [];
        foreach ($datas as $name => $data) {
            match ($name) {
                'links' => $objects['links'] = self::toLinks($data),
                default => null
            };
        }

        return new self(...$objects);
    }

    /**
     * @param array<int,array<string,string>> $datas
     *
     * @return array<int,\ActivityPhp\Type\NodeInfo\NodeInfoLink>
     */
    private static function toLinks(array $datas): array
    {
        $list = [];
        foreach ($datas as $data) {
            $list[] = new NodeInfoLink(...$data);
        }

        return $list;
    }

    public function getFirst(): ?NodeInfoLink
    {
        return $this->links[0];
    }
}
