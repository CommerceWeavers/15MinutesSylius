<?php

declare(strict_types=1);

namespace App\Promotion\Type;

use App\Brand\Model\BrandType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\PercentType;
use Symfony\Component\Form\FormBuilderInterface;

final class BrandTypeBasedPercentageConfigurationType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add(BrandType::Regular->name, PercentType::class, [
                'required' => false,
                'html5' => true,
                'scale' => 2,
            ])
            ->add(BrandType::Premium->name, PercentType::class, [
                'required' => false,
                'html5' => true,
                'scale' => 2,
            ])
            ->add(BrandType::Supreme->name, PercentType::class, [
                'required' => false,
                'html5' => true,
                'scale' => 2,
            ])
        ;
    }
}
