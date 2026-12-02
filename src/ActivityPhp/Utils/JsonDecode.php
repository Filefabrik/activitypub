<?php

declare(strict_types=1);

namespace ActivityPhp\Utils;

use JsonException;

final class JsonDecode
{
    /**
     * hardening tool
     *
     * @throws JsonException
     */
    public static function toArray($json): array
    {
        return json_decode($json, true, 512, JSON_THROW_ON_ERROR);
    }
}
