<?php

declare (strict_types=1);
namespace AYPKVendor\Webauthn\Counter;

use AYPKVendor\Webauthn\CredentialRecord;
interface CounterChecker
{
    public function check(CredentialRecord $credentialRecord, int $currentCounter): void;
}
