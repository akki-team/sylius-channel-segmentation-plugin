<?php
declare(strict_types=1);


namespace Akki\Plugin\SyliusChannelSegmentationPlugin\Menu\Admin;

use Akki\Plugin\SyliusChannelSegmentationPlugin\Admin\Menu\ItemNameCollection;
use Sylius\Bundle\UiBundle\Menu\Event\MenuBuilderEvent;

final class ChannelPoolAdminMenuListener
{
    public function addChannelPool(MenuBuilderEvent $event): void
    {
        $menu = $event->getMenu();
        $configurationMenu = $menu->getChild('configuration');
        $configurationMenu
            ->addChild('channel_pools', ['route' => 'akki_admin_channel_pool_index'])
            ->setLabel('akki.ui.channel_pool.label')
            ->setLabelAttribute("icon", "users");

        $orderedItemNames = ItemNameCollection::fromItem($configurationMenu)
            ->moveToAfter('channel_pools', 'channels')
            ->toArray();

        $configurationMenu->reorderChildren($orderedItemNames);
    }
}