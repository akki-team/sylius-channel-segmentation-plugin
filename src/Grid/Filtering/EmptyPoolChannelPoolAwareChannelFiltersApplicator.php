<?php

namespace Akki\Plugin\SyliusChannelSegmentationPlugin\Grid\Filtering;

use Akki\Plugin\SyliusChannelSegmentationPlugin\Context\AdminChannelPoolContextInterface;
use Sylius\Component\Grid\Data\DataSourceInterface;

final class EmptyPoolChannelPoolAwareChannelFiltersApplicator implements ChannelFiltersApplicatorInterface
{
    private ChannelFiltersApplicatorInterface $decorated;
    private AdminChannelPoolContextInterface  $adminChannelPoolContext;

    public function __construct(
        ChannelFiltersApplicatorInterface $decorated,
        AdminChannelPoolContextInterface  $adminChannelPoolContext
    )
    {
        $this->decorated = $decorated;
        $this->adminChannelPoolContext = $adminChannelPoolContext;
    }

    public function apply(DataSourceInterface $dataSource): void
    {
        if (true === $this->adminChannelPoolContext->hasChannelPool()) {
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
