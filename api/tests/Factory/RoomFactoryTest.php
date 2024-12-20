<?php declare(strict_types=1);

namespace App\Tests\Factory;

use App\Entity\Story;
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
        $room = $this->roomFactory->generateRoom(10, new Story('test', []));

        $this->assertEquals(10, $room->getSurfaces()->count());
        $this->assertNotNull($room->getName());
    }

    public function test_generate_multiple_rooms(): void
    {
        $rooms = $this->roomFactory->generateRooms(3, 4, new Story('test', []));

        $this->assertCount(3, $rooms);
        $this->assertEquals(4, $rooms[0]->getSurfaces()->count());
    }
}