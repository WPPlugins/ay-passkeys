<?php

declare (strict_types=1);
namespace AYPKVendor\CBOR\OtherObject;

use AYPKVendor\CBOR\Normalizable;
use AYPKVendor\CBOR\OtherObject as Base;
final class NullObject extends Base implements Normalizable
{
    public function __construct()
    {
        parent::__construct(self::OBJECT_NULL, null);
    }
    public static function create(): self
    {
        return new self();
    }
    public static function supportedAdditionalInformation(): array
    {
        return [self::OBJECT_NULL];
    }
    public static function createFromLoadedData(int $additionalInformation, ?string $data): Base
    {
        return new self();
    }
    public function normalize(): ?string
    {
        return null;
    }
}
