<?php

declare (strict_types=1);
namespace AYPKVendor\Webauthn\MetadataService;

use AYPKVendor\Webauthn\MetadataService\Statement\MetadataStatement;
interface MetadataStatementRepository
{
    public function findOneByAAGUID(string $aaguid): ?MetadataStatement;
}
