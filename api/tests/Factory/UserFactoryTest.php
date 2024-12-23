<?php declare(strict_types=1);

namespace App\Tests\Factory;

use App\Factory\UserFactory;
use PHPUnit\Framework\TestCase;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

class UserFactoryTest extends TestCase
{
    public UserFactory $userFactory;

    public function setUp(): void
    {
        $passwordHasherMock = $this->createMock(UserPasswordHasherInterface::class);

        $passwordHasherMock
            ->method('hashPassword')
            ->willReturn('hashed_password');

        $this->userFactory = new UserFactory($passwordHasherMock);
    }

    public function test_can_generate_a_user(): void
    {
        $user = [$this->userFactory->generateUser()];

        $this->assertCount(1, $user);
    }

    public function test_can_generate_multiple_projects(): void
    {
        $users = $this->userFactory->generateUsers(userCount: 3);

        $this->assertCount(3, $users);
    }
}