<?php

declare(strict_types=1);

namespace App\Promotion\Generator;

use Sylius\Component\Core\Model\PromotionInterface;
use Sylius\Component\Promotion\Generator\PromotionCouponGeneratorInstruction;
use Sylius\Component\Promotion\Generator\PromotionCouponGeneratorInterface;

final readonly class PromotionBasedCouponsGenerator
{
    public function __construct(private PromotionCouponGeneratorInterface $couponGenerator)
    {
    }

    public function generate(PromotionInterface $promotion): void
    {
        $instruction = new PromotionCouponGeneratorInstruction(
            10,
            $promotion->getStartsAt()->format('Y').'_',
            5,
            '_'.strtoupper(str_replace(' ', '_', $promotion->getName())),
            null,
            null,
        );

        $this->couponGenerator->generate($promotion, $instruction);
    }
}
