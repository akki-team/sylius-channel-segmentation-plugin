<?php

declare(strict_types=1);

namespace Akki\Plugin\SyliusChannelSegmentationPlugin\Admin\Menu;

use Sylius\Bundle\UiBundle\Menu\Event\MenuBuilderEvent;

class AdminMenuListener
{
    public function addUserPoolTypeEntry(MenuBuilderEvent $event): void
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
