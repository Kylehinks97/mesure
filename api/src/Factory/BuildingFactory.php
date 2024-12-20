<?php declare(strict_types=1);

namespace App\Factory;

use App\Entity\Building;

class BuildingFactory
{
    public function generateBuildingName(): string
    {
        $names = [
            'Block A',
            'Block B',
            'Block C',
            'North Offices',
            'South Offices',
            'East Offices',
            'West Offices',
        ];

        return $names[array_rand($names)];
    }

    public function generateBuilding(int $storyCount, int $roomCount, int $surfaceCount): Building
    {
        $building = new Building(
            name: $this->generateBuildingName(),
            stories: []
        );

        $stories = (new StoryFactory())->generateStories($storyCount, $roomCount, $surfaceCount, $building);

        $building->addStories($stories);

        return $building;
    }

    public function generateBuildings(int $buildingCount, int $storyCount, int $roomCount, $surfaceCount): array
    {
        $buildings = [];

        for ($i = 0; $i < $buildingCount; $i++) {
            $buildings[] = $this->generateBuilding($storyCount, $roomCount, $surfaceCount);
        }

        return $buildings;
    }
}