<?php

declare (strict_types=1);
namespace AYPKVendor\Webauthn\CeremonyStep;

use function AYPKVendor\trigger_deprecation;
use AYPKVendor\Webauthn\AttestationStatement\AttestationStatementSupportManager;
use AYPKVendor\Webauthn\AuthenticatorAssertionResponse;
use AYPKVendor\Webauthn\AuthenticatorAttestationResponse;
use AYPKVendor\Webauthn\CredentialRecord;
use AYPKVendor\Webauthn\Exception\AuthenticatorResponseVerificationException;
use AYPKVendor\Webauthn\PublicKeyCredentialCreationOptions;
use AYPKVendor\Webauthn\PublicKeyCredentialRequestOptions;
use AYPKVendor\Webauthn\PublicKeyCredentialSource;
final readonly class CheckAttestationFormatIsKnownAndValid implements CeremonyStep
{
    public function __construct(private AttestationStatementSupportManager $attestationStatementSupportManager)
    {
    }
    public function process(CredentialRecord $credentialRecord, AuthenticatorAssertionResponse|AuthenticatorAttestationResponse $authenticatorResponse, PublicKeyCredentialRequestOptions|PublicKeyCredentialCreationOptions $publicKeyCredentialOptions, ?string $userHandle, string $host): void
    {
        if ($credentialRecord instanceof PublicKeyCredentialSource) {
            \AYPKVendor\trigger_deprecation('web-auth/webauthn-lib', '5.3', 'Passing a PublicKeyCredentialSource to "%s::process()" is deprecated, pass a CredentialRecord instead.', self::class);
        }
        $attestationObject = $authenticatorResponse->attestationObject;
        if ($attestationObject === null) {
            return;
        }
        $fmt = $attestationObject->attStmt->fmt;
        $this->attestationStatementSupportManager->has($fmt) || throw AuthenticatorResponseVerificationException::create('Unsupported attestation statement format.');
        $attestationStatementSupport = $this->attestationStatementSupportManager->get($fmt);
        $clientDataJSONHash = hash('sha256', $authenticatorResponse->clientDataJSON->rawData, \true);
        $attestationStatementSupport->isValid($clientDataJSONHash, $attestationObject->attStmt, $attestationObject->authData) || throw AuthenticatorResponseVerificationException::create('Invalid attestation statement.');
    }
}
