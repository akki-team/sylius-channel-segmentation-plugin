<?php
declare(strict_types=1);


namespace Akki\Plugin\SyliusChannelSegmentationPlugin\Entity\Taxonomy;

use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;
use Sylius\Component\Channel\Model\ChannelInterface;

trait TaxonChannelsAwareTrait
{
    /**
     * @ORM\ManyToMany(targetEntity="App\Entity\Channel\Channel")
     * @ORM\JoinTable(
     *     name="akki_taxon_channel",
     *     joinColumns={@ORM\JoinColumn(name="taxon_id", referencedColumnName="id")},
     *     inverseJoinColumns={@ORM\JoinColumn(name="channel_id", referencedColumnName="id")}
     *     )
     */
    #[ORM\ManyToMany(targetEntity: ChannelInterface::class)]
    #[ORM\JoinTable(name: 'akki_taxon_channel')]
    #[ORM\JoinColumn(name: 'taxon_id', referencedColumnName: 'id')]
    #[ORM\InverseJoinColumn(name: 'channel_id', referencedColumnName: 'id')]
    protected Collection|ArrayCollection|null $channels;

    public function __construct()
    {
        $this->channels = new ArrayCollection();
    }

    public function getChannels(): Collection|ArrayCollection
    {
        return $this->channels;
    }

    public function addChannel(ChannelInterface $channel): void
    {
        if (!$this->hasChannel($channel)) {
            $this->channels->add($channel);
        }
    }

    public function removeChannel(ChannelInterface $channel): void
    {
        if ($this->hasChannel($channel)) {
            $this->channels->removeElement($channel);
        }
    }

    public function hasChannel(ChannelInterface $channel): bool
    {
        return $this->channels->contains($channel);
    }
}