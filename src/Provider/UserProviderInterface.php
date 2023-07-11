<?php
declare(strict_types=1);


namespace Akki\Plugin\SyliusChannelSegmentationPlugin\Provider;

use Akki\Plugin\SyliusChannelSegmentationPlugin\Entity\Channel\ChannelPoolInterface;
use Sylius\Component\User\Model\UserInterface;

interface UserProviderInterface
{
    public function findOneByEmail(string $email): ?UserInterface;

    public function findOneByEmailChannelPool(ChannelPoolInterface $channelPool, string $email):?UserInterface;
}