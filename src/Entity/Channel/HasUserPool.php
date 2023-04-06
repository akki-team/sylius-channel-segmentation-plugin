<?php

declare(strict_types=1);

namespace AkkiTeam\SyliusUserPoolsPlugin\Entity\Channel;

use AkkiTeam\SyliusUserPoolsPlugin\Entity\UserPool\UserPoolInterface;
use Doctrine\ORM\Mapping as ORM;

trait HasUserPool
{
    /**
     * @ORM\ManyToOne(targetEntity="AkkiTeam\SyliusUserPoolsPlugin\Entity\UserPool\UserPool", inversedBy="channels")
     * @ORM\JoinColumn(name="user_pool_id", referencedColumnName="id", nullable=true)
     * @ORM\Cache(usage="NONSTRICT_READ_WRITE")
     */
    private ?UserPoolInterface $userPool;

    public function getUserPool(): ?UserPoolInterface
    {
        return $this->userPool;
    }

    public function setUserPool(?UserPoolInterface $userPool): void
    {
        $this->userPool = $userPool;
    }
}
