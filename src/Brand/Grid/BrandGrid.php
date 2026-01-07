<?php

declare(strict_types=1);

namespace App\Brand\Grid;

use App\Brand\Entity\Brand;
use Sylius\Bundle\GridBundle\Builder\Action\CreateAction;
use Sylius\Bundle\GridBundle\Builder\Action\DeleteAction;
use Sylius\Bundle\GridBundle\Builder\Action\UpdateAction;
use Sylius\Bundle\GridBundle\Builder\Field\StringField;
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
        ;

        $gridBuilder
            ->addAction(CreateAction::create(), 'main')
            ->addAction(UpdateAction::create(), 'item')
            ->addAction(DeleteAction::create(), 'item')
        ;
    }
}
