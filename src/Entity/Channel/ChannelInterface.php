<?php

declare(strict_types=1);

namespace AkkiTeam\SyliusUserPoolsPlugin\Entity\Channel;

use AkkiTeam\SyliusUserPoolsPlugin\Entity\UserPool\UserPoolInterface;
use Sylius\Component\Channel\Model\ChannelInterface as BaseChannelInterface;

interface ChannelInterface extends BaseChannelInterface
{
    public function getUserPool(): ?UserPoolInterface;

    public function setUserPool(?UserPoolInterface $userPool): void;
}
