<?php declare(strict_types=1);

namespace App\Factory;

use App\Entity\User;
use Faker\Factory;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

class UserFactory
{
    private UserPasswordHasherInterface $passwordHasher;

    public function __construct(UserPasswordHasherInterface $passwordHasher)
    {
        $this->passwordHasher = $passwordHasher;
    }

    public function generateUserEmail(): string
    {
        return Factory::create()->email;
    }

    public function generateUserRoles(): array
    {
        $roles = [
            'ROLE_USER',
            'ROLE_ADMIN',
        ];

        return [$roles[array_rand($roles)]];
    }

    public function generateUserPassword(): string
    {
        $faker = Factory::create();

        $password = $faker->password;

        return $this->passwordHasher->hashPassword(new User(
            email: 'test@gmail.com',
            roles: [],
            password: '',
            projects: []
        ), $password);
    }

    public function generateUser(): User
    {
        return new User(
            email: $this->generateUserEmail(),
            roles: $this->generateUserRoles(),
            password: $this->generateUserPassword(),
            projects: []
        );
    }

    public function generateUsers(
        int $userCount,
    ): array
    {
        $projects = [];

        for ($i = 0; $i < $userCount; $i++) {
            $projects[] = $this->generateUser();
        }

        return $projects;
    }
}