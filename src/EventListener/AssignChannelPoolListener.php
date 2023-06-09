<?php

namespace Akki\Plugin\SyliusChannelSegmentationPlugin\EventListener;

use Akki\Plugin\SyliusChannelSegmentationPlugin\Entity\Channel\ChannelPoolInterface;
use Akki\Plugin\SyliusChannelSegmentationPlugin\Entity\Pool\ChannelPoolsAwareInterface;
use Sylius\Component\Core\Model\AdminUserInterface;
use Symfony\Component\Security\Http\Event\LoginSuccessEvent;

final class AssignChannelPoolListener
{
    public function __construct()
    {
    }

    public function onLoginSuccess(LoginSuccessEvent $loginSuccessEvent): void
    {
        $user = $loginSuccessEvent->getAuthenticatedToken()->getUser();

        if (false === $user instanceof AdminUserInterface || false === $user instanceof ChannelPoolsAwareInterface) {
            return;
        }

        /** @var ChannelPoolInterface $channelPool */
        $channelPool = $user->getChannelPools()->first();

        $session = $loginSuccessEvent->getRequest()->getSession();

        $session->set('channel_pool', $channelPool->getCode());
    }
}