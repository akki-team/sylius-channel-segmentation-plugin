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
            ->addChild('user_pools', ['route' => 'akki_team_admin_user_pool_index'])
            ->setLabel('akki_team.ui.user_pools')
            ->setLabelAttribute("icon", "users");

        $orderedItemNames = ItemNameCollection::fromItem($configurationMenu)
            ->moveToAfter('user_pools', 'channels')
            ->toArray();

        $configurationMenu->reorderChildren($orderedItemNames);
    }
}
