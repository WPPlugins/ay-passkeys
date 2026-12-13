<?php

declare (strict_types=1);
namespace AYPKVendor\Webauthn\MetadataService;

use AYPKVendor\Webauthn\MetadataService\Statement\StatusReport;
interface StatusReportRepository
{
    /**
     * @return StatusReport[]
     */
    public function findStatusReportsByAAGUID(string $aaguid): array;
}
