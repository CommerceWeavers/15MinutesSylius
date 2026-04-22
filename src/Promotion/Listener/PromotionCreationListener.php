<?php

declare(strict_types=1);

namespace App\Promotion\Listener;

use App\Promotion\Generator\PromotionBasedCouponsGenerator;
use Sylius\Component\Core\Model\PromotionInterface;
use Sylius\Resource\Symfony\EventDispatcher\GenericEvent;
use Symfony\Component\EventDispatcher\Attribute\AsEventListener;

#[AsEventListener('sylius.promotion.post_create', 'generateCoupons')]
final readonly class PromotionCreationListener
{
    public function __construct(private PromotionBasedCouponsGenerator $promotionBasedCouponsGenerator)
    {
    }

    public function generateCoupons(GenericEvent $event): void
    {
        $promotion = $event->getSubject();
        if (!$promotion instanceof PromotionInterface) {
            return;
        }

        if (!$promotion->isCouponBased()) {
            return;
        }

        $this->promotionBasedCouponsGenerator->generate($promotion);
    }
}
