<?php

declare(strict_types=1);

namespace App\Brand\Listener;

use App\Brand\Entity\Brand;
use App\Entity\Product\Product;
use App\Entity\Product\ProductReview;
use Sylius\Abstraction\StateMachine\StateMachineInterface;
use Sylius\Component\Core\ProductReviewTransitions;
use Symfony\Component\EventDispatcher\Attribute\AsEventListener;
use Symfony\Component\Workflow\Event\CompletedEvent;

#[AsEventListener(
    event: 'workflow.sylius_product_review.completed.'.ProductReviewTransitions::TRANSITION_ACCEPT,
    method: 'promoteBrand',
)]
final readonly class ReviewAcceptListener
{
    private const int ACCEPTED_REVIEWS_FOR_PREMIUM_BRAND = 2;
    private const int ACCEPTED_REVIEWS_FOR_SUPREME_BRAND = 4;

    private StateMachineInterface $stateMachine;

    public function __construct(StateMachineInterface $stateMachine)
    {
        $this->stateMachine = $stateMachine;
    }

    public function promoteBrand(CompletedEvent $event): void
    {
        /** @var ProductReview $productReview */
        $productReview = $event->getSubject();
        /** @var Product $product */
        $product = $productReview->getReviewSubject();
        /** @var Brand|null $brand */
        $brand = $product->getBrand();

        if ($brand === null) {
            return;
        }

        if ($brand->countNegativeReviews() > $brand->countPositiveReviews()) {
            $this->applyTransitionIfPossible($brand, 'degrade');

            return;
        }

        if ($brand->countPositiveReviews() < self::ACCEPTED_REVIEWS_FOR_PREMIUM_BRAND) {
            return;
        }

        if ($brand->countPositiveReviews() < self::ACCEPTED_REVIEWS_FOR_SUPREME_BRAND) {
            $this->applyTransitionIfPossible($brand, 'mark_premium');

            return;
        }

        $this->applyTransitionIfPossible($brand, 'mark_supreme');
    }

    private function applyTransitionIfPossible(Brand $brand, string $transition): void
    {
        if ($this->stateMachine->can($brand, 'app_brand', $transition)) {
            $this->stateMachine->apply($brand, 'app_brand', $transition);
        }
    }
}
