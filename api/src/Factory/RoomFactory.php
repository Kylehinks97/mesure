<?php

namespace App\Factory;

use App\Entity\Room;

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

    public function generateRoom(int $surfaceCount): Room
    {
        $surfaceFactory = new SurfaceFactory();

        $room = new Room(
            name: $this->generateRoomName(),
            surfaces: [],
        );

        $surfaces = $surfaceFactory->generateSurfaces($surfaceCount, $room);

        $room->addSurfaces($surfaces);

        return $room;
    }

    public function generateRooms(int $roomCount, $surfaceCount): array
    {
        $rooms = [];

        for ($i = 0; $i < $roomCount; $i++) {
            $rooms[] = $this->generateRoom($surfaceCount);
        }

        return $rooms;
    }
}