<?php

declare(strict_types=1);

namespace Akki\Plugin\SyliusChannelSegmentationPlugin\DependencyInjection\Compiler;

use Akki\Plugin\SyliusChannelSegmentationPlugin\DependencyInjection\Configurator\ValidatorBuilderConfigurator;
use Symfony\Component\DependencyInjection\Compiler\CompilerPassInterface;
use Symfony\Component\DependencyInjection\ContainerBuilder;
use Symfony\Component\DependencyInjection\Reference;

final class ValidatorBuilderConfiguratorPass implements CompilerPassInterface
{

    public function process(ContainerBuilder $container): void
    {
        $definition = $container->findDefinition('validator.builder');

        $definition->setConfigurator(new Reference(ValidatorBuilderConfigurator::class));
    }
}
