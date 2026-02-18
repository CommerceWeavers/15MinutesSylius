<?php

declare(strict_types=1);

namespace App\Brand\Form\Type;

use Sylius\Bundle\ResourceBundle\Form\Type\AbstractResourceType;
use Symfony\Component\Form\Extension\Core\Type\EmailType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;

final class BrandType extends AbstractResourceType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('name', TextType::class, ['label' =>  'Name'])
            ->add('code', TextType::class, ['label' =>  'Code'])
            ->add('email', EmailType::class, ['label' =>  'Email'])
        ;
    }
}
