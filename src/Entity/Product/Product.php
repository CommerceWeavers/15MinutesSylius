<?php

declare(strict_types=1);

namespace App\Entity\Product;

use App\Brand\Entity\Brand;
use Doctrine\ORM\Mapping as ORM;
use Sylius\Component\Core\Model\Product as BaseProduct;
use Sylius\Component\Product\Model\ProductTranslationInterface;
use Sylius\MolliePlugin\Entity\ProductInterface;
use Sylius\MolliePlugin\Entity\ProductTrait;

#[ORM\Entity]
#[ORM\Table(name: 'sylius_product')]
class Product extends BaseProduct implements ProductInterface
{
    use ProductTrait;

    #[ORM\ManyToOne(targetEntity: Brand::class, inversedBy: 'products')]
    private ?Brand $brand = null;

    #[ORM\Column(name: 'manufakturer_sku', type: 'string', nullable: true)]
    private ?string $manufacturerSku = null;

    public function getBrand(): ?Brand
    {
        return $this->brand;
    }

    public function setBrand(?Brand $brand): void
    {
        $this->brand = $brand;
    }

    public function getManufacturerSku(): ?string
    {
        return $this->manufacturerSku;
    }

    public function setManufacturerSku(?string $manufacturerSku): void
    {
        $this->manufacturerSku = $manufacturerSku;
    }

    public function countPositiveReviews(): int
    {
        $count = 0;

        foreach ($this->getAcceptedReviews() as $review) {
            if ($review->getRating() >= 4) {
                $count++;
            }
        }

        return $count;
    }

    public function countNegativeReviews(): int
    {
        $count = 0;

        foreach ($this->getAcceptedReviews() as $review) {
            if ($review->getRating() < 4) {
                $count++;
            }
        }

        return $count;
    }

    protected function createTranslation(): ProductTranslationInterface
    {
        return new ProductTranslation();
    }
}
