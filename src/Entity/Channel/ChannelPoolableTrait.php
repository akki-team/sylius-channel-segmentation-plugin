<?php
declare(strict_types=1);


namespace Akki\Plugin\SyliusChannelSegmentationPlugin\Entity\Channel;

use Akki\Plugin\SyliusChannelSegmentationPlugin\Entity\Pool\ChannelPoolTrait;
use Doctrine\ORM\Mapping as ORM;

trait ChannelPoolableTrait
{
    use ChannelPoolTrait;

    /**
     * @ORM\ManyToOne(targetEntity="Akki\Plugin\SyliusChannelSegmentationPlugin\Entity\Channel\ChannelPool", inversedBy="channels")
     * @ORM\JoinColumn(name="channel_pool_id", referencedColumnName="id")
     */
    #[ORM\ManyToOne(targetEntity:ChannelPoolInterface::class, inversedBy: 'channels')]
    #[ORM\JoinColumn(name: 'channel_pool_id', referencedColumnName: 'id')]
    protected ?ChannelPoolInterface $channelPool = null;
}