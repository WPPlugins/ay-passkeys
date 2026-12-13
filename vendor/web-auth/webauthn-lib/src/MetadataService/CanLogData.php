<?php

declare (strict_types=1);
namespace AYPKVendor\Webauthn\MetadataService;

use AYPKVendor\Psr\Log\LoggerInterface;
interface CanLogData
{
    public function setLogger(LoggerInterface $logger): void;
}
