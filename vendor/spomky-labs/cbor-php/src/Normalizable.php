<?php

declare (strict_types=1);
namespace AYPKVendor\CBOR;

interface Normalizable
{
    /**
     * @return mixed|null
     */
    public function normalize();
}
