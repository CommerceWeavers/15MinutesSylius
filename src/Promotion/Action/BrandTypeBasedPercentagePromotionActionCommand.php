<?php

declare(strict_types=1);

namespace App\Promotion\Action;

use App\Entity\Order\Order;
use App\Promotion\Type\BrandTypeBasedPercentageConfigurationType;
use Sylius\Bundle\PromotionBundle\Attribute\AsPromotionAction;
use Sylius\Component\Order\Factory\AdjustmentFactoryInterface;
use Sylius\Component\Order\Model\AdjustmentInterface;
use Sylius\Component\Promotion\Action\PromotionActionCommandInterface;
use Sylius\Component\Promotion\Model\PromotionInterface;
use Sylius\Component\Promotion\Model\PromotionSubjectInterface;
use Sylius\Resource\Exception\UnexpectedTypeException;

#[AsPromotionAction(self::TYPE, 'Brand type-based percentage', BrandTypeBasedPercentageConfigurationType::class)]
final readonly class BrandTypeBasedPercentagePromotionActionCommand implements PromotionActionCommandInterface
{
    public const string TYPE = 'brand_type_based_percentage';
    public const string ADJUSTMENT_TYPE = 'brand_discount';

    public function __construct(private AdjustmentFactoryInterface $adjustmentFactory)
    {
    }

    public function execute(
        PromotionSubjectInterface $subject,
        array $configuration,
        PromotionInterface $promotion
    ): bool {
        if (!$subject instanceof Order) {
            throw new UnexpectedTypeException($subject, Order::class);
        }

        $mainBrand = $subject->getMainBrand();
        if ($mainBrand === null) {
            return false;
        }

        $brandType = $mainBrand->getType();
        if (!isset($configuration[$brandType])) {
            return false;
        }

        $discountPercentage = $configuration[$brandType];
        $discount = $this->createAdjustment($subject->getTotal(), $discountPercentage, $promotion);

        $subject->addAdjustment($discount);

        return true;
    }

    public function revert(
        PromotionSubjectInterface $subject,
        array $configuration,
        PromotionInterface $promotion
    ): void {
        if (!$subject instanceof Order) {
            throw new UnexpectedTypeException($subject, Order::class);
        }

        $subject->removeAdjustmentsRecursively(self::ADJUSTMENT_TYPE);
    }

    private function createAdjustment(
        int $price,
        float $discount,
        PromotionInterface $promotion
    ): AdjustmentInterface {
        return $this->adjustmentFactory->createWithData(
            self::ADJUSTMENT_TYPE,
            $promotion->getName(),
            -1 * ((int) ($discount * $price)),
        );
    }
}
