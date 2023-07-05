<?php

namespace Akki\Plugin\SyliusChannelSegmentationPlugin\EventListener;

use Akki\Plugin\SyliusChannelSegmentationPlugin\Entity\Channel\ChannelPoolInterface;
use Akki\Plugin\SyliusChannelSegmentationPlugin\Entity\Pool\ChannelPoolsAwareInterface;
use Sylius\Component\Core\Model\AdminUserInterface;
use Symfony\Component\HttpFoundation\Session\SessionInterface;
use Symfony\Component\Security\Core\Event\AuthenticationSuccessEvent;
use Symfony\Component\Security\Http\Event\InteractiveLoginEvent;
use Symfony\Component\Security\Http\Event\LoginSuccessEvent;

final class AssignChannelPoolListener
{
    private SessionInterface $session;

    public function __construct(SessionInterface $session)
    {
        $this->session = $session;
    }

    public function onLoginSuccess(InteractiveLoginEvent $loginSuccessEvent): void
    {
        $user = $loginSuccessEvent->getAuthenticationToken()->getUser();

        if (false === $user instanceof AdminUserInterface || false === $user instanceof ChannelPoolsAwareInterface) {
            return;
        }

        /** @var ChannelPoolInterface $channelPool */
        $channelPool = $user->getChannelPools()->first();

        $this->session->set('channel_pool', $channelPool->getCode());
    }
}
