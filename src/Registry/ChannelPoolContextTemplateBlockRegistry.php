<?php

namespace Akki\Plugin\SyliusChannelSegmentationPlugin\Registry;

use Akki\Plugin\SyliusChannelSegmentationPlugin\Context\AdminChannelPoolContextInterface;
use Akki\Plugin\SyliusChannelSegmentationPlugin\Context\ChannelPoolContextInterface;
use Akki\Plugin\SyliusChannelSegmentationPlugin\Context\ContextInterface;
use Sylius\Bundle\UiBundle\Registry\TemplateBlock;
use Sylius\Bundle\UiBundle\Registry\TemplateBlockRegistryInterface;

final class ChannelPoolContextTemplateBlockRegistry implements TemplateBlockRegistryInterface
{
    private TemplateBlockRegistryInterface   $decorated;
    private ContextInterface                 $context;
    private ChannelPoolContextInterface      $channelPoolContext;
    private AdminChannelPoolContextInterface $adminChannelPoolContext;

    public function __construct(
        TemplateBlockRegistryInterface   $decorated,
        ContextInterface                 $context,
        ChannelPoolContextInterface      $channelPoolContext,
        AdminChannelPoolContextInterface $adminChannelPoolContext
    )
    {
        $this->decorated = $decorated;
        $this->context = $context;
        $this->channelPoolContext = $channelPoolContext;
        $this->adminChannelPoolContext = $adminChannelPoolContext;
    }

    public function all(): array
    {
        return $this->decorated->all();
    }

    public function findEnabledForEvents(array $eventNames): array
    {
        $blocks = $this->decorated->findEnabledForEvents($eventNames);

        return array_filter($blocks, function (TemplateBlock $block) {
            $context = $block->getContext();

            if (false === array_key_exists('channel_pool', $context)) {
                return true;
            }

            $channelPool = $this->context->isAdmin() ? $this->adminChannelPoolContext->getChannelPool() : $this->channelPoolContext->getChannelPool();

            if (null === $channelPool) {
                return false;
            }

            return $context['channel_pool'] === $channelPool->getCode();
        });
    }

}
