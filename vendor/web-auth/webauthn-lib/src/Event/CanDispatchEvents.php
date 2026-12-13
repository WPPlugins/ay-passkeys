<?php

declare (strict_types=1);
namespace AYPKVendor\Webauthn\Event;

use AYPKVendor\Psr\EventDispatcher\EventDispatcherInterface;
interface CanDispatchEvents
{
    public function setEventDispatcher(EventDispatcherInterface $eventDispatcher): void;
}
