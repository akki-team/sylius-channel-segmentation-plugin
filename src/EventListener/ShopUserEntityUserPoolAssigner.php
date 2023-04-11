<?php

declare(strict_types=1);

namespace AkkiTeam\SyliusUserPoolsPlugin\EventListener;

use AkkiTeam\SyliusUserPoolsPlugin\Context\UserPoolContextInterface;
use AkkiTeam\SyliusUserPoolsPlugin\Entity\User\ShopUserInterface;

class ShopUserEntityUserPoolAssigner
{
    public function __construct(private readonly UserPoolContextInterface $userPoolContext)
    {
    }

    public function assignUserPool(ShopUserInterface $shopUser): void
    {
        if ($shopUser->getUserPool() !== null) {
            return;
        }

        $userPool = $this->userPoolContext->getUserPool();

        $shopUser->setUserPool($userPool);
    }
}
