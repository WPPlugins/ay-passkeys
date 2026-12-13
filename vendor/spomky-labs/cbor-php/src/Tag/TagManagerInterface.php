<?php

declare (strict_types=1);
namespace AYPKVendor\CBOR\Tag;

use AYPKVendor\CBOR\CBORObject;
interface TagManagerInterface
{
    public function createObjectForValue(int $additionalInformation, ?string $data, CBORObject $object): TagInterface;
}
