<?php
declare(strict_types=1);


namespace Akki\Plugin\SyliusChannelSegmentationPlugin\Context;

use Akki\Plugin\SyliusChannelSegmentationPlugin\Entity\Channel\ChannelPoolInterface;

interface ChannelPoolContextInterface
{
    public function getChannelPool(): ?ChannelPoolInterface;

    public function hasChannelPool(): bool;
}