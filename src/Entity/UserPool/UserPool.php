<?php

declare(strict_types=1);

namespace AkkiTeam\SyliusUserPoolsPlugin\Entity\UserPool;

use AkkiTeam\SyliusUserPoolsPlugin\Entity\Channel\ChannelInterface;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;
use Sylius\Component\Resource\Model\ResourceInterface;

/**
 * @ORM\Entity
 * @ORM\Table(name="akkiteam_user_pool")
 */
class UserPool implements UserPoolInterface, ResourceInterface
{
    /**
     * @var int $id
     * @ORM\Id
     * @ORM\GeneratedValue(strategy="AUTO")
     * @ORM\Column(type="integer")
     */
    protected $id;

    /**
     * @var string $name
     * @ORM\Column(type="string")
     */
    protected $name;

    /**
     * @var $channels Collection
     * @ORM\OneToMany(
     *     targetEntity="AkkiTeam\SyliusUserPoolsPlugin\Entity\Channel\ChannelInterface",
     *     mappedBy="userPool"
     * )
     */
    protected $channels;

    /**
     * @var $users Collection
     * @ORM\OneToMany(targetEntity="AkkiTeam\SyliusUserPoolsPlugin\Entity\User\ShopUserInterface", mappedBy="userPool")
     */
    protected $users;

    public function __construct()
    {
        $this->channels = new ArrayCollection();
        $this->users = new ArrayCollection();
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

    public function getUsers(): Collection
    {
        return $this->users;
    }

    /**
     * @param Collection $users
     */
    public function setUsers(Collection $users): void
    {
        $this->users = $users;
    }
}
