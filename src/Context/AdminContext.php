<?php
declare(strict_types=1);


namespace Akki\Plugin\SyliusChannelSegmentationPlugin\Context;

use Symfony\Component\HttpFoundation\RequestStack;


final class AdminContext implements AdminContextInterface
{
    public function __construct(
        private readonly RequestStack        $requestStack
    )
    {
    }

    public function isAdmin(): bool
    {
        if (null === $masterRequest = $this->requestStack->getMainRequest()) {
            return false;
        }
        $syliusParameters = $masterRequest->get('_sylius', []);
        return array_key_exists('section', $syliusParameters) && 'admin' === $syliusParameters['section'];
    }

}
