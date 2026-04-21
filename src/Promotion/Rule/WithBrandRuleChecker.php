<?php

declare(strict_types=1);

namespace App\Promotion\Rule;

use App\Brand\Entity\Brand;
use App\Entity\Order\Order;
use App\Entity\Order\OrderItem;
use App\Entity\Product\Product;
use App\Promotion\Type\WithBrandRuleConfigurationType;
use Sylius\Bundle\PromotionBundle\Attribute\AsPromotionRuleChecker;
use Sylius\Component\Promotion\Checker\Rule\RuleCheckerInterface;
use Sylius\Component\Promotion\Exception\UnsupportedTypeException;
use Sylius\Component\Promotion\Model\PromotionSubjectInterface;
use Sylius\Resource\Doctrine\Persistence\RepositoryInterface;

#[AsPromotionRuleChecker(self::TYPE, 'With brand', WithBrandRuleConfigurationType::class)]
final readonly class WithBrandRuleChecker implements RuleCheckerInterface
{
    public const string TYPE = 'with_brand';

    public function __construct(private RepositoryInterface $brandRepository)
    {
    }

    public function isEligible(PromotionSubjectInterface $subject, array $configuration): bool
    {
        if (!$subject instanceof Order) {
            throw new UnsupportedTypeException($subject, Order::class);
        }

        if (!isset($configuration['brand'])) {
            return false;
        }

        /** @var int $targetBrandId */
        $targetBrandId = $configuration['brand'];
        /** @var Brand $targetBrand */
        $targetBrand = $this->brandRepository->find($targetBrandId);

        /** @var OrderItem $item */
        foreach ($subject->getItems() as $item) {
            /** @var Product $product */
            $product = $item->getProduct();
            /** @var ?Brand $brand */
            $brand = $product->getBrand();

            if ($brand !== null && $brand === $targetBrand) {
                return true;
            }
        }

        return false;
    }
}
