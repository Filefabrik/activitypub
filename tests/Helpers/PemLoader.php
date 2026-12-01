<?php

declare(strict_types=1);

namespace ActivityPhpTest\Helpers;

final class PemLoader
{
    public static function getDistantPrivatePem(): false|string
    {
        $path = dirname(__DIR__, 1).'/WebServer/distant/keys/private.pem';

        return file_get_contents($path);
    }

    public static function getDistantPublicPem(): false|string
    {
        $path = dirname(__DIR__, 1).'/WebServer/distant/keys/public.pem';

        return file_get_contents($path);
    }
}
