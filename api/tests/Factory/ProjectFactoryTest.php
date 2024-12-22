<?php declare(strict_types=1);

namespace App\Tests\Factory;

use App\Entity\Building;
use App\Factory\ProjectFactory;
use App\Factory\StoryFactory;
use PHPUnit\Framework\TestCase;

class ProjectFactoryTest extends TestCase
{
    public ProjectFactory $projectFactory;

    public function setUp(): void
    {
        $this->projectFactory = new ProjectFactory();
    }

    public function test_can_generate_a_project(): void
    {
        $project = $this->projectFactory->generateProject(
            siteCount: 2,
            buildingCount: 2,
            storyCount: 2,
            roomCount: 5,
            surfaceCount: 4,
        );

        foreach ($project->getSites() as $site) {
            $this->assertCount(2, $site->getBuildings());
        }
    }

    public function test_can_generate_multiple_projects(): void
    {
        $projects = $this->projectFactory->generateProjects(
            projectCount: 3,
            siteCount: 2,
            buildingCount: 2,
            storyCount: 3,
            roomCount: 5,
            surfaceCount: 4,
        );

        $this->assertCount(3, $projects);
    }
}