<?php

declare(strict_types=1);

namespace Akki\Plugin\SyliusChannelSegmentationPlugin\Entity\Customer;

use Akki\Plugin\SyliusChannelSegmentationPlugin\Entity\UserPool\UserPoolInterface;
use Doctrine\ORM\Mapping as ORM;

trait HasUserPool
{
    /**
     * @var UserPoolInterface $userPool
     * @ORM\ManyToOne(targetEntity="Akki\Plugin\SyliusChannelSegmentationPlugin\Entity\UserPool\UserPool", inversedBy="customers")
     * @ORM\JoinColumn(name="user_pool_id")
     */
    protected $userPool = null;

    public function getUserPool(): ?UserPoolInterface
    {
        return $this->userPool;
    }

    public function setUserPool(?UserPoolInterface $userPool): void
    {
        $this->userPool = $userPool;
    }
}
