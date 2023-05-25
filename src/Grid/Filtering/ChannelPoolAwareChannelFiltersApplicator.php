<?php
declare(strict_types=1);


namespace Akki\Plugin\SyliusChannelSegmentationPlugin\Grid\Filtering;

use Akki\Plugin\SyliusChannelSegmentationPlugin\Context\AdminChannelPoolContextInterface;
use Akki\Plugin\SyliusChannelSegmentationPlugin\Entity\Channel\ChannelPoolInterface;
use Akki\Plugin\SyliusChannelSegmentationPlugin\Entity\Pool\ChannelPoolAwareInterface;
use Sylius\Component\Grid\Data\DataSourceInterface;

final class ChannelPoolAwareChannelFiltersApplicator implements ChannelFiltersApplicatorInterface
{
    public function __construct(
        private readonly AdminChannelPoolContextInterface $adminChannelPoolContext)
    {
    }

    public function apply(DataSourceInterface $dataSource, array $channelIds): void
    {
        $expr = $dataSource->getExpressionBuilder();

        if(false === empty($channelIds)) {
            $channelPoolIds = array_map(static fn(ChannelPoolInterface $channelPool) => $channelPool->getId(), $this->adminChannelPoolContext->getChannelPools());
            $dataSource->restrict($expr->in('channelPool.id', $channelPoolIds));
        }else{
            $dataSource->restrict($expr->in('channelPool.id', [0]));
        }
    }

    public function supports(string $class): bool
    {
        $reflection = new \ReflectionClass($class);

        return true === $reflection->implementsInterface(ChannelPoolAwareInterface::class);
    }

}