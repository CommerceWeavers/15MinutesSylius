<?php

declare(strict_types=1);

namespace App\Brand\Fixture;

use App\Brand\Entity\Brand;
use Doctrine\ORM\EntityManagerInterface;
use Faker\Generator;
use Sylius\Bundle\FixturesBundle\Fixture\AbstractFixture;
use Sylius\Resource\Factory\FactoryInterface;
use Symfony\Component\Config\Definition\Builder\ArrayNodeDefinition;

final class BrandFixture extends AbstractFixture
{
    public function __construct(
        private readonly FactoryInterface $brandFactory,
        private readonly EntityManagerInterface $entityManager,
        private readonly Generator $faker,
    ) {
    }

    public function load(array $options): void
    {
        for ($i = 0; $i < $options['count']; $i++) {
            /** @var Brand $brand */
            $brand = $this->brandFactory->createNew();
            $brand->setName($this->faker->words(2, true));
            $brand->setCode($this->faker->uuid());
            $brand->setEmail($this->faker->email());

            $this->entityManager->persist($brand);
        }

        $this->entityManager->flush();
    }

    public function getName(): string
    {
        return 'brand';
    }

    protected function configureOptionsNode(ArrayNodeDefinition $optionsNode): void
    {
        $optionsNode
            ->children()->integerNode('count')
        ;
    }
}
