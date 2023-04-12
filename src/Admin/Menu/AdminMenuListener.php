<?php

declare(strict_types=1);

namespace AkkiTeam\SyliusUserPoolsPlugin\Admin\Menu;

use Sylius\Bundle\UiBundle\Menu\Event\MenuBuilderEvent;
use Symfony\Component\EventDispatcher\Attribute\AsEventListener;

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
            ->moveToAfter(value: 'user_pools', after: 'channels')
            ->toArray();

        $configurationMenu->reorderChildren($orderedItemNames);
    }
}
