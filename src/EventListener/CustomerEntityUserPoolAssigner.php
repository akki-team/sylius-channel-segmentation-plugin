<?php

declare(strict_types=1);

namespace Akki\Plugin\SyliusChannelSegmentationPlugin\EventListener;

use Akki\Plugin\SyliusChannelSegmentationPlugin\Context\UserPoolContextInterface;
use Akki\Plugin\SyliusChannelSegmentationPlugin\Entity\Customer\CustomerInterface;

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
