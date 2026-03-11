<?php

declare(strict_types=1);

namespace App\Component\User;

use App\Entity\User;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

class UserFactory

{
    public function __construct(private UserPasswordHasherInterface $passwordHasher)
    {

    }

    public function create(string $givenName, string $email, $password): User
    {

        $user = new User();

        $hashedPassword = $this->passwordHasher->hashPassword($user, $password);

        $user->setGivenName($givenName);
        $user->setEmail($email);
        $user->setPassword($hashedPassword);
        $user->setCreatedAt(new \DateTimeImmutable('now', new \DateTimeZone('Asia/Tashkent')));
        $user->setUpdatedAt(new \DateTimeImmutable('now', new \DateTimeZone('Asia/Tashkent')));

        return $user;
    }
}
