<?php
declare(strict_types=1);


namespace Akki\Plugin\SyliusChannelSegmentationPlugin\Entity\Pool;

use Akki\Plugin\SyliusChannelSegmentationPlugin\Entity\Channel\ChannelPoolInterface;

interface ChannelPoolAwareInterface
{
    public function getChannelPool(): ?ChannelPoolInterface;

    public function setChannelPool(?ChannelPoolInterface $channelPool): void;

    public function hasChannelPool():bool;
}