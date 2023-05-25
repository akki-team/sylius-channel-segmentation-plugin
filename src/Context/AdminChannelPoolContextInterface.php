<?php
declare(strict_types=1);


namespace Akki\Plugin\SyliusChannelSegmentationPlugin\Context;

use Akki\Plugin\SyliusChannelSegmentationPlugin\Entity\Channel\ChannelPoolInterface;

interface AdminChannelPoolContextInterface
{
    /**
     * @return ChannelPoolInterface[]
     */
    public function getChannelPools(): array;

    public function hasChannelPools():bool;
}