<?php
declare(strict_types=1);


namespace Akki\Plugin\SyliusChannelSegmentationPlugin\EventListener;

use Symfony\Component\HttpKernel\Event\RequestEvent;
use Symfony\Component\Validator\Mapping\Loader\LoaderInterface;
use Symfony\Component\Validator\ValidatorBuilder;

final class AddCustomerClassMetadataLoader
{
    private ValidatorBuilder $validatorBuilder;
    private LoaderInterface  $customerClassMetadataLoader;

    public function __construct(
        ValidatorBuilder $validatorBuilder,
        LoaderInterface  $customerClassMetadataLoader
    )
    {
        $this->validatorBuilder = $validatorBuilder;
        $this->customerClassMetadataLoader = $customerClassMetadataLoader;
    }

    public function onKernelRequest(RequestEvent $event): void
    {
        $this->validatorBuilder->addLoader($this->customerClassMetadataLoader);
    }
}
