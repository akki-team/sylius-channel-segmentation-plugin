<?php
declare(strict_types=1);


namespace Akki\Plugin\SyliusChannelSegmentationPlugin\Context;

use Sylius\Component\Core\Model\ChannelInterface;

interface AdminChannelContextInterface
{
    /** @return ChannelInterface[] */
    public function getChannels(): array;

    public function hasChannels(): bool;

    public function hasChannel(ChannelInterface $channel): bool;
}
