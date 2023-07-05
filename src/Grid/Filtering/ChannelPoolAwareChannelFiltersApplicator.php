<?php
declare(strict_types=1);


namespace Akki\Plugin\SyliusChannelSegmentationPlugin\Grid\Filtering;

use Akki\Plugin\SyliusChannelSegmentationPlugin\Context\AdminChannelPoolContextInterface;
use Akki\Plugin\SyliusChannelSegmentationPlugin\Entity\Channel\ChannelPoolInterface;
use Akki\Plugin\SyliusChannelSegmentationPlugin\Entity\Pool\ChannelPoolAwareInterface;
use Sylius\Component\Grid\Data\DataSourceInterface;

final class ChannelPoolAwareChannelFiltersApplicator implements ChannelFiltersApplicatorInterface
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
        $channelPool = $this->adminChannelPoolContext->getChannelPool();

        if (null === $channelPool) {
            return;
        }

        $dataSource->restrict($expr->equals('channelPool.id', $channelPool));
    }

    public function supports(string $class): bool
    {
        $reflection = new \ReflectionClass($class);

        return true === $reflection->implementsInterface(ChannelPoolAwareInterface::class);
    }

}
