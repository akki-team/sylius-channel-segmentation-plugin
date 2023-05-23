<?php
declare(strict_types=1);


namespace Akki\Plugin\SyliusChannelSegmentationPlugin\Grid\Filtering;

use Sylius\Component\Grid\Data\DataSourceInterface;

interface ChannelFiltersApplicatorInterface
{
    public function apply(DataSourceInterface $dataSource, array $channelIds): void;

    public function supports(string $class): bool;
}