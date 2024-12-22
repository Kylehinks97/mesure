<?php declare(strict_types=1);

namespace App\Factory;

use App\Entity\Building;
use App\Entity\Site;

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

    public function generateBuilding(int $storyCount, int $roomCount, int $surfaceCount, Site $site): Building
    {
        $building = new Building(
            name: $this->generateBuildingName(),
            stories: []
        );

        $building->setSite($site);

        $stories = (new StoryFactory())->generateStories($storyCount, $roomCount, $surfaceCount, $building);

        $building->addStories($stories);

        return $building;
    }

    public function generateBuildings(int $buildingCount, int $storyCount, int $roomCount, int $surfaceCount, Site $site): array
    {
        $buildings = [];

        for ($i = 0; $i < $buildingCount; $i++) {
            $buildings[] = $this->generateBuilding($storyCount, $roomCount, $surfaceCount, $site);
        }

        return $buildings;
    }
}