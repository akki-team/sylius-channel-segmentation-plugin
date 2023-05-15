<?php

declare(strict_types=1);

namespace Akki\Plugin\SyliusChannelSegmentationPlugin;

use Akki\Plugin\SyliusChannelSegmentationPlugin\DependencyInjection\Compiler\AddCustomerClassMetadataLoaderPass;
use Sylius\Bundle\CoreBundle\Application\SyliusPluginTrait;
use Symfony\Component\DependencyInjection\ContainerBuilder;
use Symfony\Component\HttpKernel\Bundle\Bundle;

final class AkkiSyliusChannelSegmentationPlugin extends Bundle
{
    use SyliusPluginTrait;

    public function build(ContainerBuilder $container): void
    {
        parent::build($container);

        $container->addCompilerPass(new AddCustomerClassMetadataLoaderPass());
    }
}
