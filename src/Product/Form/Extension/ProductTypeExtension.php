<?php

declare(strict_types=1);

namespace App\Product\Form\Extension;

use App\Brand\Entity\Brand;
use Sylius\Bundle\ProductBundle\Form\Type\ProductType;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractTypeExtension;
use Symfony\Component\Form\FormBuilderInterface;

final class ProductTypeExtension extends AbstractTypeExtension
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('brand', EntityType::class, [
                'class' => Brand::class,
                'choice_label' => 'name',
                'placeholder' => 'Choose a brand',
            ])
        ;
    }

    public static function getExtendedTypes(): iterable
    {
        yield ProductType::class;
    }
}
