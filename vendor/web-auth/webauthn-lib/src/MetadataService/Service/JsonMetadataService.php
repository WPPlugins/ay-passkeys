<?php

declare (strict_types=1);
namespace AYPKVendor\Webauthn\MetadataService\Service;

use function array_key_exists;
use AYPKVendor\Psr\EventDispatcher\EventDispatcherInterface;
use AYPKVendor\Symfony\Component\Serializer\Encoder\JsonEncoder;
use AYPKVendor\Symfony\Component\Serializer\SerializerInterface;
use AYPKVendor\Webauthn\AttestationStatement\AttestationStatementSupportManager;
use AYPKVendor\Webauthn\Denormalizer\WebauthnSerializerFactory;
use AYPKVendor\Webauthn\Event\CanDispatchEvents;
use AYPKVendor\Webauthn\Event\MetadataStatementFound;
use AYPKVendor\Webauthn\Event\NullEventDispatcher;
use AYPKVendor\Webauthn\Exception\MissingMetadataStatementException;
use AYPKVendor\Webauthn\MetadataService\Statement\MetadataStatement;
final class JsonMetadataService implements MetadataService, CanDispatchEvents
{
    /**
     * @var MetadataStatement[]
     */
    private array $statements = [];
    private EventDispatcherInterface $dispatcher;
    private readonly SerializerInterface $serializer;
    /**
     * @param string[] $statements
     */
    public function __construct(array $statements, ?SerializerInterface $serializer = null)
    {
        $this->dispatcher = new NullEventDispatcher();
        $this->serializer = $serializer ?? (new WebauthnSerializerFactory(AttestationStatementSupportManager::create()))->create();
        foreach ($statements as $statement) {
            $this->addStatement($statement);
        }
    }
    public function setEventDispatcher(EventDispatcherInterface $eventDispatcher): void
    {
        $this->dispatcher = $eventDispatcher;
    }
    public function list(): iterable
    {
        yield from array_keys($this->statements);
    }
    public function has(string $aaguid): bool
    {
        return array_key_exists($aaguid, $this->statements);
    }
    public function get(string $aaguid): MetadataStatement
    {
        array_key_exists($aaguid, $this->statements) || throw MissingMetadataStatementException::create($aaguid);
        $mds = $this->statements[$aaguid];
        $this->dispatcher->dispatch(MetadataStatementFound::create($mds));
        return $mds;
    }
    private function addStatement(string $statement): void
    {
        $mds = $this->serializer->deserialize($statement, MetadataStatement::class, JsonEncoder::FORMAT);
        if ($mds->aaguid === null) {
            return;
        }
        $this->statements[$mds->aaguid] = $mds;
    }
}
