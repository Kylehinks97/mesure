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
        $surfaces = $this->generateSurfaces($surfaceCount);

        return new Room(
            name: $this->generateRoomName(),
            surfaces: $surfaces,
        );
    }

    private function generateSurfaces(int $surfaceCount): array
    {
        $surfaceFactory = new SurfaceFactory();

        $surfaces = [];

        for ($i = 0; $i < $surfaceCount; $i++) {
            if ($i % 2 === 0) {
                $surfaces[] = $surfaceFactory->generateSquareSurface(random_int(10, 100));
            } else {
                $surfaces[] = $surfaceFactory->generateRectangularSurface(random_int(10, 100), random_int(10, 100));
            }
        }

        return $surfaces;
    }
}