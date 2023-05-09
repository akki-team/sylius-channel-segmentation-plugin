<?php

declare(strict_types=1);

namespace Akki\Plugin\SyliusChannelSegmentationPlugin\Context;

use Akki\Plugin\SyliusChannelSegmentationPlugin\Entity\UserPool\UserPoolInterface;

interface UserPoolContextInterface
{
    public function getUserPool(): UserPoolInterface;
}
