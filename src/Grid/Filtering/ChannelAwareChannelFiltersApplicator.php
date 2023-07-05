<?php
declare(strict_types=1);


namespace Akki\Plugin\SyliusChannelSegmentationPlugin\Grid\Filtering;

use Akki\Plugin\SyliusChannelSegmentationPlugin\Context\AdminChannelContextInterface;
use Sylius\Component\Channel\Model\ChannelAwareInterface;
use Sylius\Component\Channel\Model\ChannelInterface;
use Sylius\Component\Grid\Data\DataSourceInterface;

final class ChannelAwareChannelFiltersApplicator implements ChannelFiltersApplicatorInterface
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

        $dataSource->restrict($expr->in('channel.id', $channels));
    }

    public function supports(string $class): bool
    {
        $reflection = new \ReflectionClass($class);

        return true === $reflection->implementsInterface(ChannelAwareInterface::class);
    }

}
