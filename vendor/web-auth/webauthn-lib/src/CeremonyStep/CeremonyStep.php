<?php

declare (strict_types=1);
namespace AYPKVendor\Webauthn\CeremonyStep;

use AYPKVendor\Webauthn\AuthenticatorAssertionResponse;
use AYPKVendor\Webauthn\AuthenticatorAttestationResponse;
use AYPKVendor\Webauthn\CredentialRecord;
use AYPKVendor\Webauthn\PublicKeyCredentialCreationOptions;
use AYPKVendor\Webauthn\PublicKeyCredentialRequestOptions;
interface CeremonyStep
{
    public function process(CredentialRecord $credentialRecord, AuthenticatorAssertionResponse|AuthenticatorAttestationResponse $authenticatorResponse, PublicKeyCredentialRequestOptions|PublicKeyCredentialCreationOptions $publicKeyCredentialOptions, ?string $userHandle, string $host): void;
}
