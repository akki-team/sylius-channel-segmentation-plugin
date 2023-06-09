<?php

namespace Akki\Plugin\SyliusChannelSegmentationPlugin\Registry;

use Akki\Plugin\SyliusChannelSegmentationPlugin\Context\AdminChannelPoolContextInterface;
use Sylius\Bundle\UiBundle\Registry\TemplateBlock;
use Sylius\Bundle\UiBundle\Registry\TemplateBlockRegistryInterface;

final class ChannelPoolContextTemplateBlockRegistry implements TemplateBlockRegistryInterface
{
    public function __construct(
        private readonly TemplateBlockRegistryInterface   $decorated,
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

            if (false === $this->adminChannelPoolContext->hasChannelPool()) {
                return false;
            }

            return $context['channel_pool'] === $this->adminChannelPoolContext->getChannelPool()->getCode();
        });
    }

}