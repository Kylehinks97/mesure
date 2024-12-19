<?php declare(strict_types=1);


use App\Entity\Room;
use App\Entity\Story;
use PHPUnit\Framework\TestCase;

class StoryTest extends TestCase
{
    public Story $story;

    public function setUp(): void {
        $this->story = new Story('test', []);
    }

    public function test_can_add_and_remove_a_room(): void {
        $newRoom = new Room('test', []);

        $this->story->addRoom($newRoom);

        $this->assertEquals(1, $this->story->getRooms()->count());

        $this->story->removeRoom($newRoom);

        $this->assertEquals(0, $this->story->getRooms()->count());
    }

    public function test_can_add_and_remove_multiple_rooms(): void {
        $newRooms = [
            new Room('test1', []),
            new Room('test2', []),
        ];

        $this->story->addRooms($newRooms);

        $this->assertEquals(2, $this->story->getRooms()->count());

        $this->story->removeRooms($newRooms);

        $this->assertEquals(0, $this->story->getRooms()->count());
    }
}
