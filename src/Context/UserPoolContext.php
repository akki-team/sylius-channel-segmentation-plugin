<?php

declare(strict_types=1);

namespace AkkiTeam\SyliusUserPoolsPlugin\Context;

use AkkiTeam\SyliusUserPoolsPlugin\Entity\Channel\ChannelInterface;
use AkkiTeam\SyliusUserPoolsPlugin\Entity\UserPool\UserPoolInterface;
use Sylius\Component\Channel\Context\ChannelContextInterface;

class UserPoolContext implements UserPoolContextInterface
{
    public function __construct(
        private readonly ChannelContextInterface $channelContext
    ) {
    }

    public function getUserPool(): UserPoolInterface
    {
        /** @var ChannelInterface $channel */
        $channel = $this->channelContext->getChannel();

        return $channel->getUserPool();
    }
}
