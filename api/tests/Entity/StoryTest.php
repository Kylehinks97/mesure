<?php declare(strict_types=1);

namespace App\Tests\Entity;

use App\Entity\Building;
use App\Entity\Room;
use App\Entity\Story;
use App\Factory\StoryFactory;
use PHPUnit\Framework\TestCase;

class StoryTest extends TestCase
{
    public Story $story;

    public function setUp(): void
    {
        $this->story = (new StoryFactory())->generateStory(
            roomCount: 10,
            surfaceCount: 4,
            building: new Building('test', [])
        );
    }

    public function test_can_add_and_remove_a_room(): void
    {
        $newRoom = new Room('test', []);

        $this->story->addRoom($newRoom);

        $this->assertEquals(11, $this->story->getRooms()->count());

        $this->story->removeRoom($newRoom);

        $this->assertEquals(10, $this->story->getRooms()->count());
    }

    public function test_can_add_and_remove_multiple_rooms(): void
    {
        $newRooms = [
            new Room('test1', []),
            new Room('test2', []),
        ];

        $this->story->addRooms($newRooms);

        $this->assertEquals(12, $this->story->getRooms()->count());

        $this->story->removeRooms($newRooms);

        $this->assertEquals(10, $this->story->getRooms()->count());
    }
}
