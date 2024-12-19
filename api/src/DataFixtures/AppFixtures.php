<?php

namespace App\DataFixtures;

use App\Factory\RoomFactory;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;

class AppFixtures extends Fixture
{
    private RoomFactory $roomFactory;

    public function __construct(RoomFactory $roomFactory)
    {
        $this->roomFactory = $roomFactory;
    }

    public function load(ObjectManager $manager): void
    {
        $rooms = $this->roomFactory->generateRooms(roomCount: 1, surfaceCount: 4);

        foreach ($rooms as $room) {
            $manager->persist($room);
        }

        $manager->flush();
    }
}
