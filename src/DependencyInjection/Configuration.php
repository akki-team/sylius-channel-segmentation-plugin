<?php

declare(strict_types=1);

namespace Akki\Plugin\SyliusChannelSegmentationPlugin\DependencyInjection;

use Sylius\Component\Resource\Model\SlugAwareInterface;
use Symfony\Component\Config\Definition\Builder\TreeBuilder;
use Symfony\Component\Config\Definition\ConfigurationInterface;

final class Configuration implements ConfigurationInterface
{
    /**
     * @psalm-suppress UnusedVariable
     */
    public function getConfigTreeBuilder(): TreeBuilder
    {
        $treeBuilder = new TreeBuilder('akki_sylius_channel_segmentation');
        $root = $treeBuilder->getRootNode();

        $root
            ->children()
                ->arrayNode('slug_segmentation')
                    ->addDefaultsIfNotSet()
                    ->children()
                        ->booleanNode('enabled')->defaultFalse()->end()
                        ->arrayNode('entities')
                            ->prototype('scalar')->end()
                            ->defaultValue([SlugAwareInterface::class])
                        ->end()
                    ->end()
                ->end()
            ->end();

        return $treeBuilder;
    }
}
