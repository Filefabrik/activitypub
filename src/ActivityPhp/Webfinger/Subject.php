<?php declare(strict_types=1);

namespace ActivityPhp\Webfinger;

final class Subject
{
    public function __construct(private(set) string $subject)
    {
    }
}
