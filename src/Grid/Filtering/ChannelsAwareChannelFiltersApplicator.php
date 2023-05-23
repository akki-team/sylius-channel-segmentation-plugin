<?php
declare(strict_types=1);


namespace Akki\Plugin\SyliusChannelSegmentationPlugin\Grid\Filtering;

use Sylius\Component\Channel\Model\ChannelsAwareInterface;
use Sylius\Component\Grid\Data\DataSourceInterface;

final class ChannelsAwareChannelFiltersApplicator implements ChannelFiltersApplicatorInterface
{
    public function apply(DataSourceInterface $dataSource, array $channelIds): void
    {
        $expr = $dataSource->getExpressionBuilder();

        $dataSource->restrict($expr->in('channels.id', $channelIds));
    }

    public function supports(string $class): bool
    {
        $reflection = new \ReflectionClass($class);

        return true === $reflection->implementsInterface(ChannelsAwareInterface::class);
    }

}