<?php

declare(strict_types=1);

namespace App\Brand\Menu;

use Sylius\Bundle\AdminBundle\Menu\MainMenuBuilder;
use Sylius\Bundle\UiBundle\Menu\Event\MenuBuilderEvent;
use Symfony\Component\EventDispatcher\Attribute\AsEventListener;

#[AsEventListener(event: MainMenuBuilder::EVENT_NAME, method: 'addBrandMenu')]
final readonly class BrandMenuListener
{
    public function addBrandMenu(MenuBuilderEvent $event): void
    {
        $catalogSubmenu = $event->getMenu()->getChild('catalog');

        $catalogSubmenu
            ->addChild('brands', ['route' => 'app_admin_brand_index'])
            ->setLabel('Brands')
        ;
    }
}
