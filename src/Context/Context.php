<?php
declare(strict_types=1);


namespace Akki\Plugin\SyliusChannelSegmentationPlugin\Context;

use Symfony\Bundle\SecurityBundle\Security\FirewallMap;
use Symfony\Component\HttpFoundation\RequestStack;

class Context implements ContextInterface
{
    public function __construct(
        private readonly FirewallMap  $firewallMap,
        private readonly RequestStack $requestStack,
    )
    {
    }

    public function isAdmin(): bool
    {
        $request = $this->requestStack->getCurrentRequest();

        if (null === $request) {
            return false;
        }

        $firewallConfig = $this->firewallMap->getFirewallConfig($request);

        if (null === $firewallConfig) {
            return false;
        }

        $firewallName = $firewallConfig->getName();

        if ('admin' !== $firewallName) {
            return false;
        }

        return true;
    }

}