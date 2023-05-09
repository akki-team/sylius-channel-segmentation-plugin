<?php

declare(strict_types=1);

namespace Akki\Plugin\SyliusChannelSegmentationPlugin\Repository\User;

use Akki\Plugin\SyliusChannelSegmentationPlugin\Entity\UserPool\UserPoolInterface;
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
