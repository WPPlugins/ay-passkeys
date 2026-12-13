<?php

declare (strict_types=1);
namespace AYPKVendor\Webauthn\CeremonyStep;

interface TopOriginValidator
{
    public function validate(string $topOrigin): void;
}
