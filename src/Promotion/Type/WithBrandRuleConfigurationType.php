<?php

declare(strict_types=1);

namespace App\Promotion\Type;

use App\Brand\Entity\Brand;
use Sylius\Resource\Doctrine\Persistence\RepositoryInterface;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\CallbackTransformer;
use Symfony\Component\Form\FormBuilderInterface;

final class WithBrandRuleConfigurationType extends AbstractType
{
    public function __construct(private readonly RepositoryInterface $brandRepository)
    {
    }

    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder->add('brand', EntityType::class, [
            'class' => Brand::class,
            'choice_label' => 'name',
        ]);

        $builder->get('brand')->addModelTransformer(new CallbackTransformer(
            fn ($brandId) => $brandId ? $this->brandRepository->find($brandId) : null,
            fn (?Brand $brand) => $brand?->getId(),
        ));
    }
}
