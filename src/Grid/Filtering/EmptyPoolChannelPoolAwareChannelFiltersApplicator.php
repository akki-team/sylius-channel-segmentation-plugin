<?php

namespace Akki\Plugin\SyliusChannelSegmentationPlugin\Grid\Filtering;

use Akki\Plugin\SyliusChannelSegmentationPlugin\Context\AdminChannelPoolContextInterface;
use Sylius\Component\Grid\Data\DataSourceInterface;

final class EmptyPoolChannelPoolAwareChannelFiltersApplicator implements ChannelFiltersApplicatorInterface
{
    public function __construct(
        private readonly ChannelFiltersApplicatorInterface $decorated,
        private readonly AdminChannelPoolContextInterface  $adminChannelPoolContext
    )
    {
    }

    public function apply(DataSourceInterface $dataSource): void
    {
        if (true === $this->adminChannelPoolContext->hasChannelPools()) {
            $this->decorated->apply($dataSource);
            return;
        }

        $expr = $dataSource->getExpressionBuilder();
        $dataSource->restrict($expr->in('channelPool.id', [0]));
    }

    public function supports(string $class): bool
    {
        return $this->decorated->supports($class);
    }

}