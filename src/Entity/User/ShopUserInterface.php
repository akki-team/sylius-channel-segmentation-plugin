<?php

declare(strict_types=1);

namespace AkkiTeam\SyliusUserPoolsPlugin\Entity\User;

use AkkiTeam\SyliusUserPoolsPlugin\Entity\UserPool\UserPoolInterface;
use Sylius\Component\Core\Model\ShopUserInterface as BaseShopUserInterface;

interface ShopUserInterface extends BaseShopUserInterface
{
    public function getUserPool(): ?UserPoolInterface;

    public function setUserPool(?UserPoolInterface $userPool): void;
}
