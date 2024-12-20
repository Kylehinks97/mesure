<?php declare(strict_types=1);

namespace App\Factory;

use App\Entity\Room;
use App\Entity\Story;

class RoomFactory
{
    public function generateRoomName(): string
    {
        $names = [
            'Living room',
            'Bedroom',
            'Kitchen',
            'Dining room',
            'Bathroom',
        ];

        return $names[array_rand($names)];
    }

    public function generateRoom(int $surfaceCount, Story $story): Room
    {
        $surfaceFactory = new SurfaceFactory();

        $room = new Room(
            name: $this->generateRoomName(),
            surfaces: [],
        );

        $room->setStory($story);

        $surfaces = $surfaceFactory->generateSurfaces($surfaceCount, $room);

        $room->addSurfaces($surfaces);

        return $room;
    }

    public function generateRooms(int $roomCount, $surfaceCount, Story $story): array
    {
        $rooms = [];

        for ($i = 0; $i < $roomCount; $i++) {
            $rooms[] = $this->generateRoom($surfaceCount, $story);
        }

        return $rooms;
    }
}