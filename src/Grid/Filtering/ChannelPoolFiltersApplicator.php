<?php
declare(strict_types=1);


namespace Akki\Plugin\SyliusChannelSegmentationPlugin\Grid\Filtering;

use Akki\Plugin\SyliusChannelSegmentationPlugin\Context\AdminChannelContextInterface;
use ReflectionClass;
use Sylius\Component\Channel\Model\ChannelAwareInterface;
use Sylius\Component\Channel\Model\ChannelInterface;
use Sylius\Component\Channel\Model\ChannelsAwareInterface;
use Sylius\Component\Grid\Data\DataSourceInterface;
use Sylius\Component\Grid\Definition\Grid;
use Sylius\Component\Grid\Filtering\FiltersApplicatorInterface;
use Sylius\Component\Grid\Parameters;

final class ChannelPoolFiltersApplicator implements FiltersApplicatorInterface
{
    public function __construct(
        private readonly FiltersApplicatorInterface   $decorated,
        private readonly AdminChannelContextInterface $adminChannelContext
    )
    {
    }

    public function apply(DataSourceInterface $dataSource, Grid $grid, Parameters $parameters): void
    {
        $this->decorated->apply($dataSource, $grid, $parameters);

        $driverConfiguration = $grid->getDriverConfiguration();

        if (false === array_key_exists('class', $driverConfiguration)) {
            return;
        }

        $class = new ReflectionClass($driverConfiguration['class']);
        $expr = $dataSource->getExpressionBuilder();
        $channelIds = array_map(static fn(ChannelInterface $channel) => $channel->getId(), $this->adminChannelContext->getChannels());

        //Si l'entité peut avoir plusieurs channels, on restreint dessus
        if (true === $class->implementsInterface(ChannelsAwareInterface::class)) {
            $dataSource->restrict($expr->in('channels.id', $channelIds));
            return;
        }

        //Si l'entité peut avoir un seul channel, on restreint dessus
        if (true === $class->implementsInterface(ChannelAwareInterface::class)) {
            $dataSource->restrict($expr->in('channel.id', $channelIds));
            return;
        }

        //Est-ce qu'on fait deux décorators ? Une chaine de responsabilté pour appliquer le filtre ? Too much ?
    }

}