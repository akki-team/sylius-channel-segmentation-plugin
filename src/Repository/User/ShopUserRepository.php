<?php

declare(strict_types=1);

namespace Akki\Plugin\SyliusChannelSegmentationPlugin\Repository\User;

use Akki\Plugin\SyliusChannelSegmentationPlugin\Entity\UserPool\UserPoolInterface;
use Sylius\Bundle\UserBundle\Doctrine\ORM\UserRepository as BaseUserRepository;
use Sylius\Component\User\Model\UserInterface;

class ShopUserRepository extends BaseUserRepository implements ShopUserRepositoryInterface
{
    public function findOneByEmailWithinUserPool(string $email, UserPoolInterface $userPool): ?UserInterface
    {
        return $this->createQueryBuilder('o')
            ->innerJoin('o.customer', 'c')
            ->andWhere('o.emailCanonical = :email')
            ->andWhere('c.userPool = :userPool')
            ->setParameter('email', $email)
            ->setParameter('userPool', $userPool)
            ->getQuery()
            ->getOneOrNullResult()
            ;
    }

    public function findOneByUsernameCanonicalWithinUserPool(
        string $usernameCanonical,
        UserPoolInterface $userPool
    ): ?UserInterface {
        return $this->createQueryBuilder('o')
            ->innerJoin('o.customer', 'c')
            ->andWhere('o.usernameCanonical = :usernameCanonical')
            ->andWhere('c.userPool = :userPool')
            ->setParameter('usernameCanonical', $usernameCanonical)
            ->setParameter('userPool', $userPool)
            ->getQuery()
            ->getOneOrNullResult()
            ;
    }
}
