<?php declare(strict_types=1);

namespace App\Factory;

use App\Entity\Building;
use App\Entity\Project;
use App\Entity\Site;

class ProjectFactory
{
    public function generateProjectName(): string
    {
        $names = [
            'Amazon Project Swindon',
            'Amazon Project Sheffield',
            'Amazon Project Doncaster',
            'Amazon Project Birmingham',
            'Amazon Project Leeds',
            'Amazon Project London',
            'Amazon Project Manchester',
            'University of Nottingham',
            'University of Manchester',
            'University of Bristol',
            'University of Cambridge',
            'University of Edinburgh',
            'University of Southampton',
        ];

        return $names[array_rand($names)];
    }

    public function generateProject(
        int $siteCount,
        int $buildingCount,
        int $storyCount,
        int $roomCount,
        int $surfaceCount,
    ): Project
    {
        $project = new Project(
            name: $this->generateProjectName(),
            sites: []
        );

        $sites = (new SiteFactory())->generateSites(
            $siteCount,
            $buildingCount,
            $storyCount,
            $roomCount,
            $surfaceCount,
            $project
        );

        $project->addSites($sites);

        return $project;
    }

    public function generateProjects(
        int $projectCount,
        int $siteCount,
        int $buildingCount,
        int $storyCount,
        int $roomCount,
        int $surfaceCount,
    ): array
    {
        $projects = [];

        for ($i = 0; $i < $projectCount; $i++) {
            $projects[] = $this->generateProject(
                $siteCount,
                $buildingCount,
                $storyCount,
                $roomCount,
                $surfaceCount,
            );
        }

        return $projects;
    }
}