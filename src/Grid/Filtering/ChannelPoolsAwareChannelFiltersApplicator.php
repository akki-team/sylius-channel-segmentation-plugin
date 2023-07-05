<?php
declare(strict_types=1);


namespace Akki\Plugin\SyliusChannelSegmentationPlugin\Grid\Filtering;

use Akki\Plugin\SyliusChannelSegmentationPlugin\Context\AdminChannelPoolContextInterface;
use Akki\Plugin\SyliusChannelSegmentationPlugin\Entity\Channel\ChannelPoolInterface;
use Akki\Plugin\SyliusChannelSegmentationPlugin\Entity\Pool\ChannelPoolsAwareInterface;
use Sylius\Component\Grid\Data\DataSourceInterface;

final class ChannelPoolsAwareChannelFiltersApplicator implements ChannelFiltersApplicatorInterface
{
    private AdminChannelPoolContextInterface $adminChannelPoolContext;
    public function __construct(
        AdminChannelPoolContextInterface $adminChannelPoolContext
    )
    {
        $this->adminChannelPoolContext = $adminChannelPoolContext;
    }

    public function apply(DataSourceInterface $dataSource): void
    {
        $expr = $dataSource->getExpressionBuilder();
       // $channelPoolIds = array_map(static fn(ChannelPoolInterface $channelPool) => $channelPool->getId(), $this->adminChannelPoolContext->getChannelPool());
        //dump($expr);exit;
      //  $dataSource->restrict($expr->i('o.channelPools', $channelPoolIds));
    }

    public function supports(string $class): bool
    {
        $reflection = new \ReflectionClass($class);

        return true === $reflection->implementsInterface(ChannelPoolsAwareInterface::class);
    }

}
