<?php

declare (strict_types=1);
namespace AYPKVendor\Webauthn\Event;

use Throwable;
use AYPKVendor\Webauthn\AuthenticatorAttestationResponse;
use AYPKVendor\Webauthn\PublicKeyCredentialCreationOptions;
readonly class AuthenticatorAttestationResponseValidationFailedEvent
{
    public function __construct(public AuthenticatorAttestationResponse $authenticatorAttestationResponse, public PublicKeyCredentialCreationOptions $publicKeyCredentialCreationOptions, public string $host, public Throwable $throwable)
    {
    }
}
