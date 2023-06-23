<?php

declare(strict_types=1);

namespace Akki\Plugin\SyliusChannelSegmentationPlugin\DependencyInjection;

use Akki\Plugin\SyliusChannelSegmentationPlugin\Grid\Filtering\ChannelFiltersApplicatorInterface;
use Symfony\Component\Config\FileLocator;
use Symfony\Component\DependencyInjection\ContainerBuilder;
use Symfony\Component\DependencyInjection\Extension\Extension;
use Symfony\Component\DependencyInjection\Loader\XmlFileLoader;
use Symfony\Component\DependencyInjection\Loader\YamlFileLoader;

final class AkkiSyliusChannelSegmentationExtension extends Extension
{
    public function load(array $configs, ContainerBuilder $container): void
    {
        $config = $this->processConfiguration($this->getConfiguration([], $container), $configs);

        $loader = new XmlFileLoader($container, new FileLocator(__DIR__ . '/../Resources/config'));
        $loader->load('services.xml');

        $container
            ->registerForAutoconfiguration(ChannelFiltersApplicatorInterface::class)
            ->addTag('akki.sylius_channel_segmentation_plugin.grid.filtering.channel_pool_filters_applicator');
    }
}
