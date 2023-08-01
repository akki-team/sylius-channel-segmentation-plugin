<?php
declare(strict_types=1);


namespace Akki\Plugin\SyliusChannelSegmentationPlugin\Context;

use Akki\Plugin\SyliusChannelSegmentationPlugin\Entity\Channel\ChannelPoolInterface;

/**
 * @deprecated Use Akki\Plugin\SyliusChannelSegmentationPlugin\Context\ChannelPoolContext instead
 */
final class AdminChannelPoolContext implements AdminChannelPoolContextInterface
{
    public function __construct(
        private readonly ChannelPoolContextInterface $channelPoolContext
    )
    {
    }

    public function getChannelPool(): ?ChannelPoolInterface
    {
        return $this->channelPoolContext->getChannelPool();
    }

    public function hasChannelPool(): bool
    {
        return $this->channelPoolContext->hasChannelPool();
    }
}
