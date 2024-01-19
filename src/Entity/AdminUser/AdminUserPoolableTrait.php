<?php
declare(strict_types=1);


namespace Akki\Plugin\SyliusChannelSegmentationPlugin\Entity\AdminUser;

use Akki\Plugin\SyliusChannelSegmentationPlugin\Entity\Channel\ChannelPoolInterface;
use Akki\Plugin\SyliusChannelSegmentationPlugin\Entity\Pool\ChannelPoolsTrait;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

trait AdminUserPoolableTrait
{
    use ChannelPoolsTrait;

    /**
     * @ORM\ManyToMany(targetEntity="Akki\Plugin\SyliusChannelSegmentationPlugin\Entity\Channel\ChannelPool")
     * @ORM\JoinTable(
     *     name="akki_admin_user_channel_pool",
     *     joinColumns={@ORM\JoinColumn(name="admin_user_id", referencedColumnName="id")},
     *     inverseJoinColumns={@ORM\JoinColumn(name="channel_pool_id", referencedColumnName="id")}
     *     )
     */
    #[ORM\ManyToMany(targetEntity: ChannelPoolInterface::class)]
    #[ORM\JoinTable(name: 'akki_admin_user_channel_pool')]
    #[ORM\JoinColumn(name: 'admin_user_id', referencedColumnName: 'id')]
    #[ORM\InverseJoinColumn(name: 'channel_pool_id', referencedColumnName: 'id')]
    protected Collection|ArrayCollection|null $channelPools;
}