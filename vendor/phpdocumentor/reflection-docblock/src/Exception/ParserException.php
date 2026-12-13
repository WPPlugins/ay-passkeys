<?php

declare (strict_types=1);
namespace AYPKVendor\phpDocumentor\Reflection\Exception;

use InvalidArgumentException;
final class ParserException extends InvalidArgumentException implements ReflectionDocblockException
{
    public static function from(\AYPKVendor\PHPStan\PhpDocParser\Parser\ParserException $exception): self
    {
        return new self('Failed to parse docblock: ' . $exception->getMessage(), 0, $exception);
    }
}
