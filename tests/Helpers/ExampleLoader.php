<?php declare(strict_types=1);

namespace ActivityPhpTest\Helpers;

use UnexpectedValueException;

final class ExampleLoader
{
    public static function load($nr): string
    {
        $path = dirname(__DIR__).'/assets/vocabulary/'.$nr.'.json';
        if (file_exists($path)) {
            return file_get_contents($path);
        }
        throw new UnexpectedValueException('missing test vocabulary '.$path);
    }

    public static function messageJson(string $filename): string
    {
        $path = dirname(__DIR__).'/assets/MessageFiles/'.$filename.'.json';
        if (file_exists($path)) {
            return file_get_contents($path);
        }
        throw new UnexpectedValueException('missing test vocabulary '.$path);
    }
}
