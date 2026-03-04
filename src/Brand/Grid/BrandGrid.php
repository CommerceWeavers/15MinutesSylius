<?php

declare(strict_types=1);

namespace App\Brand\Grid;

use App\Brand\Entity\Brand;
use Sylius\Bundle\GridBundle\Builder\Action\ApplyTransitionAction;
use Sylius\Bundle\GridBundle\Builder\Action\CreateAction;
use Sylius\Bundle\GridBundle\Builder\Action\DeleteAction;
use Sylius\Bundle\GridBundle\Builder\Action\UpdateAction;
use Sylius\Bundle\GridBundle\Builder\Field\StringField;
use Sylius\Bundle\GridBundle\Builder\Field\TwigField;
use Sylius\Bundle\GridBundle\Builder\GridBuilderInterface;
use Sylius\Bundle\GridBundle\Grid\AbstractGrid;
use Sylius\Component\Grid\Attribute\AsGrid;

#[AsGrid(
    resourceClass: Brand::class,
    name: 'app_admin_brand'
)]
final class BrandGrid extends AbstractGrid
{
    public function buildGrid(GridBuilderInterface $gridBuilder): void
    {
        $gridBuilder
            ->addField(StringField::create('id')->setLabel('#'))
            ->addField(StringField::create('name')->setLabel('Name'))
            ->addField(StringField::create('code')->setLabel('Code'))
            ->addField(StringField::create('email')->setLabel('Email'))
            ->addField(StringField::create('productsCount')->setLabel('Products')->setPath('countProducts'))
            ->addField(TwigField::create('type', 'admin/brand/grid/field/type.html.twig')->setLabel('Type'))
        ;

        $gridBuilder
            ->addAction(CreateAction::create(), 'main')
            ->addAction(UpdateAction::create(), 'item')
            ->addAction(DeleteAction::create(), 'item')
            ->addAction(ApplyTransitionAction::create(
                name: 'mark_premium',
                route: 'app_admin_brand_mark_premium',
                routeParameters: ['id' => 'resource.id'],
                options: ['graph' => 'app_brand', 'transition' => 'mark_premium', 'class' => 'btn-purple', 'show_disabled' => false],
            )->setIcon('tabler:star'), 'item')
            ->addAction(ApplyTransitionAction::create(
                name: 'mark_supreme',
                route: 'app_admin_brand_mark_supreme',
                routeParameters: ['id' => 'resource.id'],
                options: ['graph' => 'app_brand', 'transition' => 'mark_supreme', 'class' => 'btn-yellow', 'show_disabled' => false],
            )->setIcon('tabler:star'), 'item')
            ->addAction(ApplyTransitionAction::create(
                name: 'mark_degrade',
                route: 'app_admin_brand_degrade',
                routeParameters: ['id' => 'resource.id'],
                options: ['graph' => 'app_brand', 'transition' => 'degrade', 'class' => 'btn-red', 'show_disabled' => false],
            )->setIcon('tabler:chevrons-down'), 'item')
        ;
    }
}
