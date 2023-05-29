<?php
declare(strict_types=1);


namespace Akki\Plugin\SyliusChannelSegmentationPlugin\Context;

use Sylius\Component\Core\Model\ChannelInterface;

final class AdminChannelContext implements AdminChannelContextInterface
{
    public function __construct(
        private readonly AdminChannelPoolContextInterface $channelPoolContext
    )
    {
    }

    public function getChannels(): array
    {
        $channels = [];

        foreach ($this->channelPoolContext->getChannelPools() as $channelPool) {
            $channels = array_merge($channels, $channelPool->getChannels()->toArray());
        }

        return array_unique($channels);
    }

    public function hasChannels(): bool
    {
        return false === empty($this->getChannels());
    }

    public function hasChannel(ChannelInterface $channel): bool
    {
        return true === in_array($channel, $this->getChannels());
    }
}
