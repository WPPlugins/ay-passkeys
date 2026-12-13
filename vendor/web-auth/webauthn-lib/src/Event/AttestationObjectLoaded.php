<?php

declare (strict_types=1);
namespace AYPKVendor\Webauthn\Event;

use AYPKVendor\Webauthn\AttestationStatement\AttestationObject;
class AttestationObjectLoaded implements WebauthnEvent
{
    public function __construct(public readonly AttestationObject $attestationObject)
    {
    }
    public static function create(AttestationObject $attestationObject): self
    {
        return new self($attestationObject);
    }
}
