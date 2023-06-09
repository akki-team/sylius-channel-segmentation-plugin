<?php
declare(strict_types=1);


namespace Akki\Plugin\SyliusChannelSegmentationPlugin\Context;

use Akki\Plugin\SyliusChannelSegmentationPlugin\Entity\Channel\ChannelPoolInterface;
use Akki\Plugin\SyliusChannelSegmentationPlugin\Entity\Pool\ChannelPoolAwareInterface;
use Sylius\Component\Channel\Context\ChannelContextInterface;

final class ChannelPoolContext implements ChannelPoolContextInterface
{
    public function __construct(
        private readonly ChannelContextInterface $channelContext
    )
    {
    }

    public function getChannelPool(): ?ChannelPoolInterface
    {
        $channel = $this->channelContext->getChannel();

        if (false === $channel instanceof ChannelPoolAwareInterface) {
            return null;
        }

        return $channel->getChannelPool();
    }

    public function hasChannelPool(): bool
    {
        return null !== $this->getChannelPool();
    }
}