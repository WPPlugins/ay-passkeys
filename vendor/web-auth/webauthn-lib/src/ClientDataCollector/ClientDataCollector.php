<?php

declare (strict_types=1);
namespace AYPKVendor\Webauthn\ClientDataCollector;

use AYPKVendor\Webauthn\AuthenticatorResponse;
use AYPKVendor\Webauthn\CollectedClientData;
use AYPKVendor\Webauthn\PublicKeyCredentialOptions;
interface ClientDataCollector
{
    /**
     * @return string[]
     */
    public function supportedTypes(): array;
    public function verifyCollectedClientData(CollectedClientData $collectedClientData, PublicKeyCredentialOptions $publicKeyCredentialOptions, AuthenticatorResponse $authenticatorResponse, string $host): void;
}
