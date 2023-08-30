<?php
declare(strict_types=1);


namespace Akki\Plugin\SyliusChannelSegmentationPlugin\Context;

use Sylius\Component\Core\Model\ChannelInterface;

/**
 * @deprecated Use Akki\Plugin\SyliusChannelSegmentationPlugin\Context\ChannelContextInterface instead
 */
final class AdminChannelContext implements AdminChannelContextInterface
{
    private AdminChannelPoolContextInterface $channelPoolContext;

    public function __construct(
        AdminChannelPoolContextInterface $channelPoolContext
    )
    {
        $this->channelPoolContext = $channelPoolContext;
    }

    public function getChannels(): array
    {
        return $this->channelPoolContext->getChannelPool()->getChannels()->toArray();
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
