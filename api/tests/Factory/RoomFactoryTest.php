<?php declare(strict_types=1);

namespace App\Tests\Factory;

use App\Factory\RoomFactory;
use PHPUnit\Framework\TestCase;

class RoomFactoryTest extends TestCase
{
    public RoomFactory $roomFactory;

    public function setUp(): void
    {
        $this->roomFactory = new RoomFactory();
    }

    public function test_generate_valid_room(): void
    {
        $room = $this->roomFactory->generateRoom(10);

        $this->assertEquals(10, $room->getSurfaces()->count());
        $this->assertNotNull($room->getName());
    }
}