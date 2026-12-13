<?php

declare (strict_types=1);
namespace AYPKVendor\Webauthn\Event;

use AYPKVendor\Webauthn\MetadataService\Statement\MetadataStatement;
final readonly class MetadataStatementFound implements WebauthnEvent
{
    public function __construct(public MetadataStatement $metadataStatement)
    {
    }
    public static function create(MetadataStatement $metadataStatement): self
    {
        return new self($metadataStatement);
    }
}
