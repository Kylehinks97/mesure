<?php declare(strict_types=1);

namespace App\Tests\Entity;

use App\Entity\Project;
use App\Entity\User;
use App\Factory\ProjectFactory;
use App\Factory\UserFactory;
use PHPUnit\Framework\TestCase;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

class UserTest extends TestCase
{
    public User $user;

    public function setUp(): void
    {
        $passwordHasherMock = $this->createMock(UserPasswordHasherInterface::class);

        $passwordHasherMock
            ->method('hashPassword')
            ->willReturn('hashed_password');

        $userFactory = new UserFactory($passwordHasherMock);

        $this->user = $userFactory->generateUser();
    }

    public function test_can_add_and_remove_a_project_for_a_user(): void
    {
        $project = (new ProjectFactory())->generateProject(
            siteCount: 1,
            buildingCount: 2,
            storyCount: 2,
            roomCount: 10,
            surfaceCount: 4,
        );

        $this->user->addProject($project);

        $this->assertCount(1, $this->user->getProjects());

        $this->user->removeProject($project);

        $this->assertCount(0, $this->user->getProjects());
    }

    public function test_can_add_and_remove_multiple_projects(): void
    {
        $newProjects = [
            new Project(name: 'test1', sites: []),
            new Project(name: 'test2', sites: []),
        ];

        $this->user->addProjects($newProjects);

        $this->assertCount(2, $this->user->getProjects());

        $this->user->removeProjects($newProjects);

        $this->assertCount(0, $this->user->getProjects());
    }
}
