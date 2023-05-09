<?php

declare(strict_types=1);

namespace Akki\Plugin\SyliusChannelSegmentationPlugin\Entity\Customer;

use Akki\Plugin\SyliusChannelSegmentationPlugin\Entity\UserPool\UserPoolInterface;
use Sylius\Component\Core\Model\CustomerInterface as BaseCustomerInterface;

interface CustomerInterface extends BaseCustomerInterface
{
    public function getUserPool(): ?UserPoolInterface;

    public function setUserPool(?UserPoolInterface $userPool): void;
}
