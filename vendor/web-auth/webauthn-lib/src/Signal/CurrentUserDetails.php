<?php

declare (strict_types=1);
namespace AYPKVendor\Webauthn\Signal;

use AYPKVendor\Webauthn\PublicKeyCredentialRpEntity;
use AYPKVendor\Webauthn\PublicKeyCredentialUserEntity;
readonly class CurrentUserDetails implements Signal
{
    public function __construct(public PublicKeyCredentialRpEntity $rp, public PublicKeyCredentialUserEntity $user)
    {
    }
}
