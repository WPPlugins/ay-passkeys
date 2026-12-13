<?php

declare (strict_types=1);
namespace AYPKVendor\Webauthn\Signal;

use AYPKVendor\Webauthn\PublicKeyCredentialDescriptor;
use AYPKVendor\Webauthn\PublicKeyCredentialRpEntity;
readonly class UnknownCredential implements Signal
{
    public function __construct(public PublicKeyCredentialRpEntity $rp, public PublicKeyCredentialDescriptor $credential)
    {
    }
}
