<?php
declare(strict_types=1);


namespace Akki\Plugin\SyliusChannelSegmentationPlugin\Grid\Filtering;

use Sylius\Component\Grid\Data\DataSourceInterface;
use Sylius\Component\Order\Model\OrderAwareInterface;

final class OrderAwareChannelFiltersApplicator implements ChannelFiltersApplicatorInterface
{
    public function apply(DataSourceInterface $dataSource, array $channelIds): void
    {
        $expr = $dataSource->getExpressionBuilder();

        if (false === empty($channelIds)) {
            $dataSource->restrict($expr->in('order.channel', $channelIds));
        }else{
            $dataSource->restrict($expr->in('order.channel', [0]));
        }

    }

    public function supports(string $class): bool
    {
        $reflection = new \ReflectionClass($class);

        return true === $reflection->implementsInterface(OrderAwareInterface::class);
    }

}