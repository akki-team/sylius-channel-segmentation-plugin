<?php

namespace Akki\Plugin\SyliusChannelSegmentationPlugin\EventListener;

use Akki\Plugin\SyliusChannelSegmentationPlugin\Entity\Channel\ChannelPool;
use Akki\Plugin\SyliusChannelSegmentationPlugin\Entity\Channel\ChannelPoolInterface;
use Akki\Plugin\SyliusChannelSegmentationPlugin\Entity\Pool\ChannelPoolsAwareInterface;
use Sylius\Component\Channel\Context\ChannelContextInterface;
use Sylius\Component\Core\Model\AdminUserInterface;
use Symfony\Component\Security\Http\Event\LoginSuccessEvent;

final class AssignChannelPoolListener
{
    private ChannelContextInterface $channelContext;

    public function __construct(ChannelContextInterface $channelContext)
    {
        $this->channelContext = $channelContext;
    }

    public function onLoginSuccess(LoginSuccessEvent $loginSuccessEvent): void
    {
        $user = $loginSuccessEvent->getAuthenticatedToken()->getUser();

        if (false === $user instanceof AdminUserInterface || false === $user instanceof ChannelPoolsAwareInterface) {
            return;
        }

        $currentChannel = $channel = $this->channelContext->getChannel();

        // set default channel base on route (currentChannel)
        $defaultChannelPool = $user->getChannelPools()->filter(function (ChannelPool $channelPool) use ($currentChannel) {
            if($channelPool->getChannels()->contains($currentChannel)) {
                return true;
            }
            return false;
        });

        /** @var ChannelPoolInterface $channelPool */
        $channelPool = $defaultChannelPool->first();


        $session = $loginSuccessEvent->getRequest()->getSession();

        $session->set('channel_pool', $channelPool->getCode());
    }
}
