<?php

declare (strict_types=1);
namespace AYPKVendor\Webauthn\Denormalizer;

use function assert;
use AYPKVendor\Symfony\Component\Serializer\Normalizer\NormalizerAwareInterface;
use AYPKVendor\Symfony\Component\Serializer\Normalizer\NormalizerAwareTrait;
use AYPKVendor\Symfony\Component\Serializer\Normalizer\NormalizerInterface;
use AYPKVendor\Webauthn\MetadataService\Statement\VerificationMethodANDCombinations;
use AYPKVendor\Webauthn\MetadataService\Statement\VerificationMethodDescriptor;
final class VerificationMethodANDCombinationsDenormalizer implements NormalizerInterface, NormalizerAwareInterface
{
    use NormalizerAwareTrait;
    /**
     * @return array<class-string, bool>
     */
    public function getSupportedTypes(?string $format): array
    {
        return [VerificationMethodANDCombinations::class => \true];
    }
    /**
     * @return array<array<string, mixed>>
     */
    public function normalize(mixed $data, ?string $format = null, array $context = []): array
    {
        assert($data instanceof VerificationMethodANDCombinations);
        /** @var array<array<string, mixed>> */
        return array_map(fn(VerificationMethodDescriptor $verificationMethod) => $this->normalizer->normalize($verificationMethod, $format, $context), $data->verificationMethods);
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return $data instanceof VerificationMethodANDCombinations;
    }
}
