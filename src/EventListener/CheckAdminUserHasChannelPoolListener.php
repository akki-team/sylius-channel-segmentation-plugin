<?php
declare(strict_types=1);


namespace Akki\Plugin\SyliusChannelSegmentationPlugin\EventListener;

use Akki\Plugin\SyliusChannelSegmentationPlugin\Entity\Pool\ChannelPoolsAwareInterface;
use Akki\Plugin\SyliusChannelSegmentationPlugin\Exception\ChannelPoolAuthenticationException;
use Sylius\Component\Core\Model\AdminUserInterface;
use Symfony\Component\Security\Http\Authenticator\Passport\Passport;
use Symfony\Component\Security\Http\Event\CheckPassportEvent;

final class CheckAdminUserHasChannelPoolListener
{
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

        //Si l'admin user n'a pas de channel pool associé, alors on stop l'authentification
        if (true === $user->getChannelPools()->isEmpty()) {
            throw new ChannelPoolAuthenticationException();
        }
    }
}