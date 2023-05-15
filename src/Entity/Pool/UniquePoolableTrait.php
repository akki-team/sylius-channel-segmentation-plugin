<?php
declare(strict_types=1);


namespace Akki\Plugin\SyliusChannelSegmentationPlugin\Entity\Pool;

use Akki\Plugin\SyliusChannelSegmentationPlugin\Entity\Channel\ChannelPoolInterface;

trait UniquePoolableTrait
{
    protected ?ChannelPoolInterface $channelPool = null;

    public function getChannelPool(): ?ChannelPoolInterface
    {
        return $this->channelPool;
    }

    public function setChannelPool(?ChannelPoolInterface $channelPool): void
    {
        $this->channelPool = $channelPool;
    }

    public function hasChannelPool(): bool
    {
        return null !== $this->channelPool;
    }
}