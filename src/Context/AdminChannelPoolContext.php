<?php
declare(strict_types=1);

namespace Akki\Plugin\SyliusChannelSegmentationPlugin\Context;

use Akki\Plugin\SyliusChannelSegmentationPlugin\Entity\Channel\ChannelPoolInterface;

final class AdminChannelPoolContext implements AdminChannelPoolContextInterface
{
    private ChannelPoolContextInterface $channelPoolContext;

    public function __construct(ChannelPoolContextInterface $channelPoolContext)
    {
        $this->channelPoolContext = $channelPoolContext;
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
