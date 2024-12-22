<?php declare(strict_types=1);

namespace App\Factory;

use App\Entity\Project;
use App\Entity\Site;

class SiteFactory
{
    public function generateSiteName(): string
    {
        $names = [
            'Doncaster site',
            'Sheffield site',
            'Swindon site',
            'Birmingham site',
            'Leeds site',
            'London site',
            'Manchester site',
            'Newcastle site',
            'Nottingham site',
            'Southampton site',
            'Wolverhampton site',
            'Bristol site',
            'Cambridge site',
            'Edinburgh site',
        ];

        return $names[array_rand($names)];
    }

    public function generateSite(
        int $buildingCount,
        int $storyCount,
        int $roomCount,
        int $surfaceCount,
        Project $project
    ): Site
    {
        $site = new Site(
            name: $this->generateSiteName(),
            buildings: []
        );

        $buildings = (new BuildingFactory())->generateBuildings(
            $buildingCount,
            $storyCount,
            $roomCount,
            $surfaceCount,
            $site
        );

        $site->setProject($project);

        $site->addBuildings($buildings);

        return $site;
    }

    public function generateSites(
        int $siteCount,
        int $buildingCount,
        int $storyCount,
        int $roomCount,
        int $surfaceCount,
        Project $project
    ): array
    {
        $sites = [];

        for ($i = 0; $i < $siteCount; $i++) {
            $sites[] = $this->generateSite(
                $buildingCount,
                $storyCount,
                $roomCount,
                $surfaceCount,
                $project
            );
        }

        return $sites;
    }
}