<?php declare(strict_types=1);

namespace App\DataFixtures;

use App\Factory\ProjectFactory;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;

class AppFixtures extends Fixture
{
    private ProjectFactory $projectFactory;

    public function __construct(ProjectFactory $projectFactory)
    {
        $this->projectFactory = $projectFactory;
    }

    public function load(ObjectManager $manager): void
    {
        $projects = $this->projectFactory->generateProjects(
            projectCount: 2,
            siteCount: 2,
            buildingCount: 2,
            storyCount: 2,
            roomCount: 2,
            surfaceCount: 2
        );

        foreach ($projects as $project) {
            $manager->persist($project);
        }

        $manager->flush();
    }
}
