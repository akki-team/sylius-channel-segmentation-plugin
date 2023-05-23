<?php
declare(strict_types=1);


namespace Akki\Plugin\SyliusChannelSegmentationPlugin\Entity\Pool;

use Akki\Plugin\SyliusChannelSegmentationPlugin\Entity\Channel\ChannelPoolInterface;
use Doctrine\Common\Collections\Collection;

interface ChannelPoolsAwareInterface
{
    public function addChannelPool(ChannelPoolInterface $channelPool): void;

    public function removeChannelPool(ChannelPoolInterface $channelPool): void;

    /**
     * @return ChannelPoolInterface[]|Collection
     */
    public function getChannelPools(): Collection;

    public function hasChannelPool(ChannelPoolInterface $channelPool): bool;
}