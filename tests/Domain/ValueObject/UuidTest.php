<?php

declare(strict_types=1);

namespace SharedKernel\Tests\Domain\ValueObject;

use PHPUnit\Framework\TestCase;
use SharedKernel\Domain\ValueObject\Uuid;

final class UuidTest extends TestCase
{
    public function testGenerateCreatesValidUuid(): void
    {
        $uuid = Uuid::generate();
        $this->assertTrue(\Ramsey\Uuid\Uuid::isValid((string) $uuid));
    }

    public function testEquality(): void
    {
        $uuid1 = Uuid::generate();
        $uuid2 = Uuid::fromString((string) $uuid1);

        $this->assertTrue($uuid1->equals($uuid2));
    }
}
