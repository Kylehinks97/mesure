<?php declare(strict_types=1);

namespace App\Tests\Factory;

use App\Entity\Site;
use App\Factory\BuildingFactory;
use PHPUnit\Framework\TestCase;

class BuildingFactoryTest extends TestCase
{
    public BuildingFactory $buildingFactory;

    public function setUp(): void
    {
        $this->buildingFactory = new BuildingFactory();
    }

    public function test_can_generate_a_building(): void
    {
        $building = $this->buildingFactory->generateBuilding(
            storyCount: 2,
            roomCount: 5,
            surfaceCount: 4,
            site: new Site('test', [])
        );

        foreach ($building->getStories() as $story) {
            $this->assertCount(5, $story->getRooms());

            foreach ($story->getRooms() as $room) {
                $this->assertCount(4, $room->getSurfaces());
            }
        }
    }

    public function test_can_generate_multiple_stories(): void
    {
        $buildings = $this->buildingFactory->generateBuildings(
            buildingCount: 3,
            storyCount: 5,
            roomCount: 4,
            surfaceCount: 3,
            site: new Site('test', [])
        );

        $this->assertCount(3, $buildings);
    }
}