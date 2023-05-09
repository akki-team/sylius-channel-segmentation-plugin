<?php

declare(strict_types=1);

namespace Akki\Plugin\SyliusChannelSegmentationPlugin\Entity\UserPool;

use Akki\Plugin\SyliusChannelSegmentationPlugin\Entity\Channel\ChannelInterface;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Sylius\Component\Resource\Model\ResourceInterface;

class UserPool implements UserPoolInterface, ResourceInterface
{
    /**
     * @var int $id
     */
    protected $id;

    /**
     * @var string $name
     */
    protected $name;

    /**
     * @var $channels Collection
     */
    protected $channels;

    /**
     * @var $customers Collection
     */
    protected $customers;

    public function __construct()
    {
        $this->channels = new ArrayCollection();
        $this->customers = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function setId(?int $id): void
    {
        $this->id = $id;
    }

    public function getName(): ?string
    {
        return $this->name;
    }

    public function setName(?string $name): void
    {
        $this->name = $name;
    }

    public function getChannels(): Collection
    {
        return $this->channels;
    }

    public function setChannels(Collection $channels): void
    {
        $this->channels = $channels;
    }

    public function addChannel(ChannelInterface $channel): void
    {
        if (!$this->channels->contains($channel)) {
            $this->channels[] = $channel;
            $channel->setUserPool($this);
        }
    }

    public function removeChannel(ChannelInterface $channel): void
    {
        if ($this->channels->contains($channel)) {
            $this->channels->removeElement($channel);

            if ($channel->getUserPool() === $this) {
                $channel->setUserPool(null);
            }
        }
    }

    public function hasChannel(ChannelInterface $channel): bool
    {
        return $this->channels->contains($channel);
    }

    public function getCustomers(): Collection
    {
        return $this->customers;
    }

    /**
     * @param Collection $customers
     */
    public function setCustomers(Collection $customers): void
    {
        $this->customers = $customers;
    }
}
