<?php

namespace Akki\Plugin\SyliusChannelSegmentationPlugin\Grid\Filtering;

use Akki\Plugin\SyliusChannelSegmentationPlugin\Context\AdminChannelContextInterface;
use Sylius\Component\Grid\Data\DataSourceInterface;

final class EmptyPoolChannelsAwareChannelFiltersApplicator implements ChannelFiltersApplicatorInterface
{
    private ChannelFiltersApplicatorInterface $decorated;
    private AdminChannelContextInterface      $adminChannelContext;

    public function __construct(
        ChannelFiltersApplicatorInterface $decorated,
        AdminChannelContextInterface      $adminChannelContext
    )
    {
        $this->decorated = $decorated;
        $this->adminChannelContext = $adminChannelContext;
    }

    public function apply(DataSourceInterface $dataSource): void
    {
        if (true === $this->adminChannelContext->hasChannels()) {
            $this->decorated->apply($dataSource);
            return;
        }

        $expr = $dataSource->getExpressionBuilder();
        $dataSource->restrict($expr->in('channels.id', [0]));
    }

    public function supports(string $class): bool
    {
        return $this->decorated->supports($class);
    }

}
