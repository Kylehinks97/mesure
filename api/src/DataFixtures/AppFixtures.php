<?php declare(strict_types=1);

namespace App\DataFixtures;

use App\Factory\BuildingFactory;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;

class AppFixtures extends Fixture
{
    private BuildingFactory $buildingFactory;

    public function __construct(BuildingFactory $buildingFactory)
    {
        $this->buildingFactory = $buildingFactory;
    }

    public function load(ObjectManager $manager): void
    {
        $buildings = $this->buildingFactory->generateBuildings(
            buildingCount: 2,
            storyCount: 3,
            roomCount: 5,
            surfaceCount: 4
        );

        foreach ($buildings as $building) {
            $manager->persist($building);
        }

        $manager->flush();
    }
}
