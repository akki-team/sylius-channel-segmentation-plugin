<?php

declare(strict_types=1);

namespace Akki\Plugin\SyliusChannelSegmentationPlugin\DependencyInjection;

use Akki\Plugin\SyliusChannelSegmentationPlugin\Context\TaxonContext;
use Akki\Plugin\SyliusChannelSegmentationPlugin\Grid\Filtering\ChannelFiltersApplicatorInterface;
use Akki\Plugin\SyliusChannelSegmentationPlugin\Validator\SlugMetadataValidator;
use Akki\Plugin\SyliusChannelSegmentationPlugin\Validator\SlugMetadataValidatorInterface;
use Sylius\Component\Resource\Model\SlugAwareInterface;
use Symfony\Component\Config\FileLocator;
use Symfony\Component\DependencyInjection\ContainerBuilder;
use Symfony\Component\DependencyInjection\Definition;
use Symfony\Component\DependencyInjection\Extension\Extension;
use Symfony\Component\DependencyInjection\Loader\XmlFileLoader;
use Symfony\Component\DependencyInjection\Reference;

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

        $this->loadSlugSegmentation($config, $container);
    }

    protected function loadSlugSegmentation(array $config, ContainerBuilder $container): void
    {
        $enabled = $config['slug_segmentation']['enabled'];

        if (false === $enabled) {
            return;
        }

        $loader = new XmlFileLoader($container, new FileLocator(__DIR__ . '/../Resources/config/services'));
        $loader->load('slug_segmentation.xml');

        $entities = $config['slug_segmentation']['entities'];

        //On vérifie que les entités qui ont été définies dans la configuration implémentent bien l'interface SlugAwareInterface OU ont une propriété slug
        foreach ($entities as $entity) {
            if ($entity === SlugAwareInterface::class) {
                continue;
            }

            $reflectionClass = new \ReflectionClass($entity);

            if (true === $reflectionClass->implementsInterface(SlugAwareInterface::class)) {
                continue;
            }

            $properties = $reflectionClass->getProperties();
            $propertiesNames = array_filter(array_map(static fn($property) => $property->getName(), $properties), static fn($propertyName) => $propertyName === 'slug');

            if (true === empty($propertiesNames)) {
                throw new \InvalidArgumentException(sprintf('Configuration error for "slug_segmentation". The entity %s must implement %s or have a property slug', $entity, SlugAwareInterface::class));
            }
        }

        $definition = new Definition(SlugMetadataValidator::class, [$entities]);
        $container->setDefinition('akki.sylius_channel_segmentation_plugin.validator.slug_metadata_validator', $definition);

        $container->setAlias(SlugMetadataValidatorInterface::class, 'akki.sylius_channel_segmentation_plugin.validator.slug_metadata_validator');

        $bundles = $container->getParameter('kernel.bundles');

        if (true === array_key_exists('BitBagSyliusElasticsearchPlugin', $bundles)) {
            $definition = new Definition(TaxonContext::class, [
                    new Reference('request_stack'),
                    new Reference('sylius.repository.taxon'),
                    new Reference('sylius.context.locale'),
                    new Reference('akki.sylius_channel_segmentation_plugin.context.channel_pool_context'),
                ]
            );

            $definition->setDecoratedService('bitbag.sylius_elasticsearch_plugin.context.taxon');
            $container->setDefinition('akki.sylius_channel_segmentation_plugin.context.taxon_context', $definition);
        }
    }
}
