<?php
declare(strict_types=1);


namespace Akki\Plugin\SyliusChannelSegmentationPlugin\Context;

use Sylius\Component\Channel\Context\ChannelContextInterface;
use Sylius\Component\Core\Model\ChannelInterface;

final class SettableChannelContext implements SettableChannelContextInterface
{
    private ChannelInterface|null $channel = null;

    public function __construct(
        private readonly ChannelContextInterface $decorated
    )
    {
    }

    public function getChannel(): ChannelInterface
    {
        if (null === $this->channel) {
            return $this->decorated->getChannel();
        }

        return $this->channel;
    }

    public function setChannel(?ChannelInterface $channel): void
    {
        $this->channel = $channel;
    }

    public function reset(): void
    {
        $this->channel = null;
    }

}
