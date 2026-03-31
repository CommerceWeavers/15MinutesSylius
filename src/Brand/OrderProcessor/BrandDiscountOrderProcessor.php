<?php

declare(strict_types=1);

namespace App\Brand\OrderProcessor;

use App\Brand\Model\BrandType;
use App\Entity\Order\OrderItem;
use App\Entity\Product\Product;
use Sylius\Bundle\OrderBundle\Attribute\AsOrderProcessor;
use Sylius\Component\Order\Factory\AdjustmentFactoryInterface;
use Sylius\Component\Order\Model\AdjustmentInterface;
use Sylius\Component\Order\Model\OrderInterface;
use Sylius\Component\Order\Processor\OrderProcessorInterface;

#[AsOrderProcessor(20)]
final readonly class BrandDiscountOrderProcessor implements OrderProcessorInterface
{
    public function __construct(
        private AdjustmentFactoryInterface $adjustmentFactory,
    ) {
    }

    public function process(OrderInterface $order): void
    {
        /** @var OrderItem $orderItem */
        foreach ($order->getItems() as $orderItem) {
            /** @var Product $product */
            $product = $orderItem->getProduct();
            $brand = $product->getBrand();
            if ($brand === null) {
                continue;
            }

            if ($brand->getType() === BrandType::Regular->value) {
                continue;
            }

            if ($brand->getType() === BrandType::Premium->value) {
                $adjustment = $this->createAdjustment($orderItem->getTotal(), 0.1);

                $orderItem->addAdjustment($adjustment);

                continue;
            }

            $adjustment = $this->createAdjustment($orderItem->getTotal(), 0.3);

            $orderItem->addAdjustment($adjustment);
        }
    }

    private function createAdjustment(int $price, float $discount): AdjustmentInterface
    {
        return $this->adjustmentFactory->createWithData(
            'brand_discount',
            'Brand discount',
            -1 * ((int) ($discount * $price)),
        );
    }
}
