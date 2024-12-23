<?php declare(strict_types=1);

namespace App\DataFixtures;

use App\Factory\ProjectFactory;
use App\Factory\UserFactory;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;

class AppFixtures extends Fixture
{
    private ProjectFactory $projectFactory;
    private UserFactory $userFactory;

    public function __construct(
        ProjectFactory $projectFactory,
        UserFactory $userFactory
    )
    {
        $this->userFactory = $userFactory;
        $this->projectFactory = $projectFactory;
    }

    public function load(ObjectManager $manager): void
    {
        $projects = $this->projectFactory->generateProjects(
            projectCount: 10,
            siteCount: 2,
            buildingCount: 2,
            storyCount: 2,
            roomCount: 2,
            surfaceCount: 2
        );

        $users = $this->userFactory->generateUsers(userCount: 5);

        foreach ($users as $index => $user) {
            if (isset($projects[$index])) {
                $user->addProject($projects[$index]);
            }
        }

        foreach (array_slice($projects, count($users)) as $project) {
            $randomUser = $users[array_rand($users)];

            $randomUser->addProject($project);
        }

        foreach ($users as $user) {
            $manager->persist($user);
        }

        $manager->flush();
    }
}
