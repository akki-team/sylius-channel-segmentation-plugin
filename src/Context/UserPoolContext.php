<?php

declare(strict_types=1);

namespace Akki\Plugin\SyliusChannelSegmentationPlugin\Context;

use Akki\Plugin\SyliusChannelSegmentationPlugin\Entity\Channel\ChannelInterface;
use Akki\Plugin\SyliusChannelSegmentationPlugin\Entity\UserPool\UserPoolInterface;
use Sylius\Component\Channel\Context\ChannelContextInterface;

class UserPoolContext implements UserPoolContextInterface
{
    /**
     * @var ChannelContextInterface
     */
    private ChannelContextInterface $channelContext;

    public function __construct(
        ChannelContextInterface $channelContext
    ) {
        $this->channelContext = $channelContext;
    }

    public function getUserPool(): UserPoolInterface
    {
        /** @var ChannelInterface $channel */
        $channel = $this->channelContext->getChannel();

        return $channel->getUserPool();
    }
}
