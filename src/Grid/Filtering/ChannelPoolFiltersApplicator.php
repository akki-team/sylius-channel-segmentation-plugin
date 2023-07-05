<?php
declare(strict_types=1);


namespace Akki\Plugin\SyliusChannelSegmentationPlugin\Grid\Filtering;

use Akki\Plugin\SyliusChannelSegmentationPlugin\Context\AdminChannelContextInterface;
use Akki\Plugin\SyliusChannelSegmentationPlugin\Context\AdminUserContextInterface;
use Akki\Plugin\SyliusChannelSegmentationPlugin\Context\ContextInterface;
use Sylius\Component\Core\Model\ChannelInterface;
use Sylius\Component\Grid\Data\DataSourceInterface;
use Sylius\Component\Grid\Definition\Grid;
use Sylius\Component\Grid\Filtering\FiltersApplicatorInterface;
use Sylius\Component\Grid\Parameters;

final class ChannelPoolFiltersApplicator implements FiltersApplicatorInterface
{
    private FiltersApplicatorInterface $decorated;
    private ContextInterface           $context;
    private AdminUserContextInterface  $adminUserContext;
    /** @var ChannelFiltersApplicatorInterface[] $filters */
    private iterable                   $filters;

    public function __construct(
        FiltersApplicatorInterface $decorated,
        ContextInterface           $context,
        AdminUserContextInterface  $adminUserContext,
        /** @var ChannelFiltersApplicatorInterface[] $filters */
        iterable                   $filters
    )
    {
        $this->decorated = $decorated;
        $this->context = $context;
        $this->adminUserContext = $adminUserContext;
        $this->filters = $filters;
    }

    public function apply(DataSourceInterface $dataSource, Grid $grid, Parameters $parameters): void
    {
        $this->decorated->apply($dataSource, $grid, $parameters);

        if (false === $this->context->isAdmin()) {
            return;
        }

        if (true === $this->adminUserContext->isSuperAdministrator()) {
            return;
        }

        $driverConfiguration = $grid->getDriverConfiguration();

        if (false === array_key_exists('class', $driverConfiguration)) {
            return;
        }

        $class = $driverConfiguration['class'];

        foreach ($this->filters as $filter) {
            if (true === $filter->supports($class)) {
                $filter->apply($dataSource);
                break;
            }
        }
    }

}
