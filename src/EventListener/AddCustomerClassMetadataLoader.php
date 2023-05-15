<?php
declare(strict_types=1);


namespace Akki\Plugin\SyliusChannelSegmentationPlugin\EventListener;

use Symfony\Component\HttpKernel\Event\RequestEvent;
use Symfony\Component\Validator\Mapping\Loader\LoaderInterface;
use Symfony\Component\Validator\ValidatorBuilder;

final class AddCustomerClassMetadataLoader
{
    public function __construct(
        private readonly ValidatorBuilder $validatorBuilder,
        private readonly LoaderInterface  $customerClassMetadataLoader,
    )
    {
    }

    public function onKernelRequest(RequestEvent $event): void
    {
        $this->validatorBuilder->addLoader($this->customerClassMetadataLoader);
    }
}