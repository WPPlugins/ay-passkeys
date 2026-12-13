<?php

declare (strict_types=1);
namespace AYPKVendor\Webauthn\Signal;

use AYPKVendor\Webauthn\PublicKeyCredentialDescriptor;
use AYPKVendor\Webauthn\PublicKeyCredentialRpEntity;
use AYPKVendor\Webauthn\PublicKeyCredentialUserEntity;
readonly class AllAcceptedCredentials implements Signal
{
    /**
     * @param PublicKeyCredentialDescriptor[] $allAcceptedCredentials
     */
    public function __construct(public PublicKeyCredentialRpEntity $rp, public PublicKeyCredentialUserEntity $user, public array $allAcceptedCredentials)
    {
    }
}
