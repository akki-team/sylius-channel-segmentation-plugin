<?php
declare(strict_types=1);


namespace Akki\Plugin\SyliusChannelSegmentationPlugin\Entity\Pool;

use Akki\Plugin\SyliusChannelSegmentationPlugin\Entity\Channel\ChannelPoolInterface;
use Doctrine\ORM\Mapping as ORM;

trait ChannelPoolTrait
{
    /**
     * @ORM\ManyToOne(targetEntity="Akki\Plugin\SyliusChannelSegmentationPlugin\Entity\Channel\ChannelPoolInterface", inversedBy="channels", cascade={"persist"})
     * @ORM\JoinColumn(name="channel_pool_id", referencedColumnName="id")
     */
    #[ORM\ManyToOne(targetEntity: ChannelPoolInterface::class, cascade: ['persist'], inversedBy: 'channels')]
    #[ORM\JoinColumn(name: 'channel_pool_id', referencedColumnName: 'id')]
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
