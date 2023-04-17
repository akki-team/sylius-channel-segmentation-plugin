<?php

declare(strict_types=1);

namespace AkkiTeam\SyliusUserPoolsPlugin\EventListener;

use AkkiTeam\SyliusUserPoolsPlugin\Context\UserPoolContextInterface;
use AkkiTeam\SyliusUserPoolsPlugin\Entity\Customer\CustomerInterface;

class CustomerEntityUserPoolAssigner
{
    /**
     * @var UserPoolContextInterface
     */
    private $userPoolContext;

    public function __construct(UserPoolContextInterface $userPoolContext)
    {
        $this->userPoolContext = $userPoolContext;
    }

    public function assignUserPool(CustomerInterface $customer): void
    {
        if ($customer->getUserPool() !== null) {
            return;
        }

        $userPool = $this->userPoolContext->getUserPool();

        $customer->setUserPool($userPool);
    }
}
