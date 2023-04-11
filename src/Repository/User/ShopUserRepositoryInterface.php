<?php

declare(strict_types=1);

namespace AkkiTeam\SyliusUserPoolsPlugin\Repository\User;

use AkkiTeam\SyliusUserPoolsPlugin\Entity\UserPool\UserPoolInterface;
use Sylius\Component\User\Model\UserInterface;
use Sylius\Component\User\Repository\UserRepositoryInterface;

interface ShopUserRepositoryInterface extends UserRepositoryInterface
{
    public function findOneByEmailWithinUserPool(string $email, UserPoolInterface $userPool): ?UserInterface;

    public function findOneByUsernameCanonicalWithinUserPool(
        string $usernameCanonical,
        UserPoolInterface $userPool
    ): ?UserInterface;
}
