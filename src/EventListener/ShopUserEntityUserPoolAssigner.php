<?php

declare(strict_types=1);

namespace AkkiTeam\SyliusUserPoolsPlugin\EventListener;

use AkkiTeam\SyliusUserPoolsPlugin\Context\UserPoolContextInterface;
use AkkiTeam\SyliusUserPoolsPlugin\Entity\User\ShopUserInterface;

class ShopUserEntityUserPoolAssigner
{
    /**
     * @var UserPoolContextInterface
     */
    private $userPoolContext;

    public function __construct(UserPoolContextInterface $userPoolContext)
    {
        $this->userPoolContext = $userPoolContext;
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
