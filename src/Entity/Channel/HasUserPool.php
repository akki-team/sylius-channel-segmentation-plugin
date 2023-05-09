<?php

declare(strict_types=1);

namespace Akki\Plugin\SyliusChannelSegmentationPlugin\Entity\Channel;

use Akki\Plugin\SyliusChannelSegmentationPlugin\Entity\UserPool\UserPoolInterface;
use Doctrine\ORM\Mapping as ORM;

trait HasUserPool
{
    /**
     * @var UserPoolInterface $userPool
     * @ORM\ManyToOne(targetEntity="Akki\Plugin\SyliusChannelSegmentationPlugin\Entity\UserPool\UserPool", inversedBy="channels")
     * @ORM\JoinColumn(name="user_pool_id", referencedColumnName="id", nullable=true)
     * @ORM\Cache(usage="NONSTRICT_READ_WRITE")
     */
    private $userPool;

    public function getUserPool(): ?UserPoolInterface
    {
        return $this->userPool;
    }

    public function setUserPool(?UserPoolInterface $userPool): void
    {
        $this->userPool = $userPool;
    }
}
