<?php
declare(strict_types=1);


namespace Akki\Plugin\SyliusChannelSegmentationPlugin\EventListener;

use Akki\Plugin\SyliusChannelSegmentationPlugin\Context\ChannelPoolContextInterface;
use Akki\Plugin\SyliusChannelSegmentationPlugin\Entity\Pool\ChannelPoolsAwareInterface;
use Akki\Plugin\SyliusChannelSegmentationPlugin\Exception\ChannelPoolAuthenticationException;
use Sylius\Component\Core\Model\AdminUserInterface;
use Symfony\Component\Security\Http\Authenticator\Passport\Passport;
use Symfony\Component\Security\Http\Event\CheckPassportEvent;

final class CheckAdminUserHasChannelPoolListener
{
    private ChannelPoolContextInterface $channelPoolContext;

    public function __construct(ChannelPoolContextInterface $channelPoolContext)
    {
        $this->channelPoolContext = $channelPoolContext;
    }

    public function onCheckPassport(CheckPassportEvent $event): void
    {
        $passport = $event->getPassport();

        if (false === $event->getPassport() instanceof Passport) {
            return;
        }

        $user = $passport->getUser();

        if (false === $user instanceof AdminUserInterface || false === $user instanceof ChannelPoolsAwareInterface) {
            return;
        }

        if (false === $user->hasChannelPool($this->channelPoolContext->getChannelPool())) {
            throw new ChannelPoolAuthenticationException();
        }
    }
}
