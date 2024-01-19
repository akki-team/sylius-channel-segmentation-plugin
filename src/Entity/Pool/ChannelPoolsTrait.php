<?php
declare(strict_types=1);


namespace Akki\Plugin\SyliusChannelSegmentationPlugin\Entity\Pool;

use Akki\Plugin\SyliusChannelSegmentationPlugin\Entity\Channel\ChannelPoolInterface;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;

trait ChannelPoolsTrait
{
    protected Collection|ArrayCollection|null $channelPools;

    public function __construct()
    {
        $this->channelPools = new ArrayCollection();
    }

    public function addChannelPool(ChannelPoolInterface $channelPool): void
    {
        if (false === $this->hasChannelPool($channelPool)) {
            $this->channelPools->add($channelPool);
        }
    }

    public function removeChannelPool(ChannelPoolInterface $channelPool): void
    {
        if (true === $this->hasChannelPool($channelPool)) {
            $this->channelPools->removeElement($channelPool);
        }
    }

    public function getChannelPools(): Collection
    {
        return $this->channelPools;
    }

    public function hasChannelPool(ChannelPoolInterface $channelPool): bool
    {
        foreach ($this->channelPools as $pool) {
            if ($pool->getId() === $channelPool->getId()) {
                return true;
            }
        }

        return false;
    }

}