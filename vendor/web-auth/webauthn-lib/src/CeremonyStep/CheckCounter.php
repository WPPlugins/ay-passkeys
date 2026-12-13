<?php

declare (strict_types=1);
namespace AYPKVendor\Webauthn\CeremonyStep;

use function AYPKVendor\trigger_deprecation;
use AYPKVendor\Webauthn\AuthenticatorAssertionResponse;
use AYPKVendor\Webauthn\AuthenticatorAttestationResponse;
use AYPKVendor\Webauthn\Counter\CounterChecker;
use AYPKVendor\Webauthn\CredentialRecord;
use AYPKVendor\Webauthn\PublicKeyCredentialCreationOptions;
use AYPKVendor\Webauthn\PublicKeyCredentialRequestOptions;
use AYPKVendor\Webauthn\PublicKeyCredentialSource;
final readonly class CheckCounter implements CeremonyStep
{
    public function __construct(private CounterChecker $counterChecker)
    {
    }
    public function process(CredentialRecord $credentialRecord, AuthenticatorAssertionResponse|AuthenticatorAttestationResponse $authenticatorResponse, PublicKeyCredentialRequestOptions|PublicKeyCredentialCreationOptions $publicKeyCredentialOptions, ?string $userHandle, string $host): void
    {
        if ($credentialRecord instanceof PublicKeyCredentialSource) {
            \AYPKVendor\trigger_deprecation('web-auth/webauthn-lib', '5.3', 'Passing a PublicKeyCredentialSource to "%s::process()" is deprecated, pass a CredentialRecord instead.', self::class);
        }
        $authData = $authenticatorResponse instanceof AuthenticatorAssertionResponse ? $authenticatorResponse->authenticatorData : $authenticatorResponse->attestationObject->authData;
        $storedCounter = $credentialRecord->counter;
        $responseCounter = $authData->signCount;
        if ($responseCounter !== 0 || $storedCounter !== 0) {
            $this->counterChecker->check($credentialRecord, $responseCounter);
        }
        $credentialRecord->counter = $responseCounter;
    }
}
