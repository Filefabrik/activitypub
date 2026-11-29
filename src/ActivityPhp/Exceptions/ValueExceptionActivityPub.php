<?php declare(strict_types=1);

namespace ActivityPhp\Exceptions;

use Exception;
use JsonException;

final class ValueExceptionActivityPub extends AbstractActivityPubException
{
    public static function jsonMessage(?array $attributes, Exception $exception): self
    {
        try {
            $message = json_encode($attributes, JSON_THROW_ON_ERROR | JSON_PRETTY_PRINT);
        } catch (JsonException $jsonException) {
            return new self(sprintf("Decoding Error: %s\n%s", $exception->getMessage(), $jsonException->getMessage()));
        }

        return new self(sprintf("%s\n%s", $exception->getMessage(), $message));
    }
}
