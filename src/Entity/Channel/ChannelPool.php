<?php
declare(strict_types=1);


namespace Akki\Plugin\SyliusChannelSegmentationPlugin\Entity\Channel;

use Akki\Plugin\SyliusChannelSegmentationPlugin\Entity\Pool\ChannelPoolAwareInterface;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Sylius\Component\Channel\Model\ChannelInterface;
use Sylius\Component\Channel\Model\ChannelsAwareInterface;

class ChannelPool implements ChannelPoolInterface, ChannelsAwareInterface
{
    protected ?int $id = null;

    protected ?string $code = null;

    protected ?string $name = null;

    protected Collection|ArrayCollection $channels;

    public function __construct()
    {
        $this->channels = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getCode(): ?string
    {
        return $this->code;
    }

    public function setCode(string $code): void
    {
        $this->code = $code;
    }

    public function getName(): ?string
    {
        return $this->name;
    }

    public function setName(string $name): void
    {
        $this->name = $name;
    }

    public function getChannels(): Collection
    {
        return $this->channels;
    }

    public function addChannel(ChannelInterface $channel): void
    {
        if (!$this->channels->contains($channel)) {
            $this->channels->add($channel);

            if (true === $channel instanceof ChannelPoolAwareInterface) {
                $channel->setChannelPool($this);
            }
        }
    }

    public function removeChannel(ChannelInterface $channel): void
    {
        if ($this->channels->contains($channel)) {
            $this->channels->removeElement($channel);

            if (true === $channel instanceof ChannelPoolAwareInterface) {
                $channel->setChannelPool(null);
            }
        }
    }

    public function hasChannel(ChannelInterface $channel): bool
    {
        return $this->channels->contains($channel);
    }

}
