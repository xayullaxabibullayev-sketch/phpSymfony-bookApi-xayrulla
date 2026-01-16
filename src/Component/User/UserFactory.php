<?php
declare(strict_types=1);

namespace App\Component\User;

use App\Entity\User;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

readonly class UserFactory
{
    public function __construct(
        private UserPasswordHasherInterface $passwordHasher
    ) {}

    /**
     * @throws \Exception
     */
    public function create(
        string $email,
        ?int $age,
        ?string $phone,
        string $gender,
        string $password
    ): User {
        $user = new User();
        $hashedPassword = $this->passwordHasher->hashPassword($user, $password);

        $user->setEmail($email);
        $user->setAge($age);
        $user->setPhone($phone);
        $user->setGender($gender);
        $user->setPassword($hashedPassword);
        $user->setCreatedAt(new \DateTimeImmutable('now', new \DateTimeZone('Asia/Tashkent')));

        return $user;
    }
}
