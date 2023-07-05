<?php
declare(strict_types=1);


namespace Akki\Plugin\SyliusChannelSegmentationPlugin\Grid\Filtering;

use Akki\Plugin\SyliusChannelSegmentationPlugin\Context\AdminChannelContextInterface;
use Sylius\Component\Channel\Model\ChannelInterface;
use Sylius\Component\Grid\Data\DataSourceInterface;
use Sylius\Component\Order\Model\OrderAwareInterface;

final class OrderAwareChannelFiltersApplicator implements ChannelFiltersApplicatorInterface
{
    private AdminChannelContextInterface $adminChannelContext;

    public function __construct(
        AdminChannelContextInterface $adminChannelContext
    )
    {
        $this->adminChannelContext = $adminChannelContext;
    }

    public function apply(DataSourceInterface $dataSource): void
    {
        $expr = $dataSource->getExpressionBuilder();
        $channels = array_map(static fn(ChannelInterface $channel) => $channel->getId(), $this->adminChannelContext->getChannels());

        if (true === empty($channels)) {
            return;
        }

        $dataSource->restrict($expr->in('order.channel', $channels));
    }

    public function supports(string $class): bool
    {
        $reflection = new \ReflectionClass($class);

        return true === $reflection->implementsInterface(OrderAwareInterface::class);
    }

}
