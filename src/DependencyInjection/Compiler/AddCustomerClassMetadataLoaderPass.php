<?php
declare(strict_types=1);


namespace Akki\Plugin\SyliusChannelSegmentationPlugin\DependencyInjection\Compiler;

use Symfony\Component\DependencyInjection\Compiler\CompilerPassInterface;
use Symfony\Component\DependencyInjection\ContainerBuilder;
use Symfony\Component\DependencyInjection\Reference;

final class AddCustomerClassMetadataLoaderPass implements CompilerPassInterface
{
    public function process(ContainerBuilder $container)
    {
        if (false === $container->hasDefinition('validator.builder')) {
            return;
        }

        $validationBuilder = $container->getDefinition('validator.builder');
        $validationBuilder->addMethodCall('addLoader', [new Reference('akki.sylius_channel_segmentation_plugin.validator.customer_class_metadata_loader')]);

        if (true === $container->hasDefinition('akki.sylius_channel_segmentation_plugin.validator.slug_aware_metadata_loader')) {
            $validationBuilder->addMethodCall('addLoader', [new Reference('akki.sylius_channel_segmentation_plugin.validator.slug_aware_metadata_loader')]);
        }

    }

}