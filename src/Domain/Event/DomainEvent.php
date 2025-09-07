<?php

declare(strict_types=1);

namespace SharedKernel\Domain\Event;

use SharedKernel\Domain\ValueObject\Uuid;

interface DomainEvent
{
    public function eventId(): Uuid;
    public function occurredOn(): \DateTimeImmutable;
}
