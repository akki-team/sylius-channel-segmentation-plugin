<?php

namespace Akki\Plugin\SyliusChannelSegmentationPlugin\Registry;

use Akki\Plugin\SyliusChannelSegmentationPlugin\Context\AdminChannelPoolContextInterface;
use Akki\Plugin\SyliusChannelSegmentationPlugin\Context\ChannelPoolContextInterface;
use Akki\Plugin\SyliusChannelSegmentationPlugin\Context\ContextInterface;
use Sylius\Bundle\UiBundle\Registry\TemplateBlock;
use Sylius\Bundle\UiBundle\Registry\TemplateBlockRegistryInterface;

final class ChannelPoolContextTemplateBlockRegistry implements TemplateBlockRegistryInterface
{
    public function __construct(
        private readonly TemplateBlockRegistryInterface   $decorated,
        private readonly ContextInterface                 $context,
        private readonly ChannelPoolContextInterface      $channelPoolContext,
        private readonly AdminChannelPoolContextInterface $adminChannelPoolContext
    )
    {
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

            $pools = $context['channel_pool'];

            if (false === is_array($pools)) {
                $pools = [$pools];
            }

            return true === in_array($channelPool->getCode(), $pools);
        });
    }

}