<?php
declare(strict_types=1);


namespace Akki\Plugin\SyliusChannelSegmentationPlugin\Grid\Filtering;

use Akki\Plugin\SyliusChannelSegmentationPlugin\Context\AdminChannelContextInterface;
use Akki\Plugin\SyliusChannelSegmentationPlugin\Context\AdminUserContextInterface;
use Sylius\Component\Core\Model\ChannelInterface;
use Sylius\Component\Grid\Data\DataSourceInterface;
use Sylius\Component\Grid\Definition\Grid;
use Sylius\Component\Grid\Filtering\FiltersApplicatorInterface;
use Sylius\Component\Grid\Parameters;

final class ChannelPoolFiltersApplicator implements FiltersApplicatorInterface
{
    public function __construct(
        private readonly FiltersApplicatorInterface $decorated,
        private readonly AdminUserContextInterface  $adminUserContext,
        /** @var ChannelFiltersApplicatorInterface[] $filters */
        private readonly iterable                   $filters
    )
    {
    }

    public function apply(DataSourceInterface $dataSource, Grid $grid, Parameters $parameters): void
    {
        $this->decorated->apply($dataSource, $grid, $parameters);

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