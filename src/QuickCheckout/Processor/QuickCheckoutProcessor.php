<?php

declare(strict_types=1);

namespace App\QuickCheckout\Processor;

use Doctrine\ORM\EntityManagerInterface;
use Sylius\Abstraction\StateMachine\StateMachineInterface;
use Sylius\Component\Core\Context\ShopperContextInterface;
use Sylius\Component\Core\Model\CustomerInterface;
use Sylius\Component\Core\Model\OrderInterface;
use Sylius\Component\Core\Model\ProductVariantInterface;
use Sylius\Component\Core\OrderCheckoutTransitions;
use Sylius\Component\Core\Repository\ProductVariantRepositoryInterface;
use Sylius\Component\Order\Context\CartContextInterface;
use Sylius\Component\Order\Modifier\OrderItemQuantityModifierInterface;
use Sylius\Component\Order\Modifier\OrderModifierInterface;
use Sylius\Resource\Factory\FactoryInterface;

final readonly class QuickCheckoutProcessor implements QuickCheckoutProcessorInterface
{
    public function __construct(
        private CartContextInterface $cartContext,
        private ShopperContextInterface $shopperContext,
        private FactoryInterface $orderItemFactory,
        private ProductVariantRepositoryInterface $productVariantRepository,
        private OrderItemQuantityModifierInterface $orderItemQuantityModifier,
        private OrderModifierInterface $orderModifier,
        private StateMachineInterface $stateMachine,
        private EntityManagerInterface $entityManager,
    ) {
    }

    public function placeOrder(int $variantId): void
    {
        /** @var OrderInterface $cart */
        $cart = $this->cartContext->getCart();

        /** @var ProductVariantInterface $productVariant */
        $productVariant = $this->productVariantRepository->find($variantId);

        $cartItem = $this->orderItemFactory->createNew();
        $cartItem->setVariant($productVariant);

        $this->orderItemQuantityModifier->modify($cartItem, 1);
        $this->orderModifier->addToOrder($cart, $cartItem);

        /** @var CustomerInterface $customer */
        $customer = $this->shopperContext->getCustomer();
        $defaultAddress = $customer->getDefaultAddress();

        $cart->setCustomer($customer);
        $cart->setCurrencyCode($this->shopperContext->getCurrencyCode());
        $cart->setLocaleCode($this->shopperContext->getLocaleCode());

        $cart->setShippingAddress(clone $defaultAddress);
        $cart->setBillingAddress(clone $defaultAddress);

        $this->stateMachine->apply($cart, OrderCheckoutTransitions::GRAPH, OrderCheckoutTransitions::TRANSITION_ADDRESS);
        $this->stateMachine->apply($cart, OrderCheckoutTransitions::GRAPH, OrderCheckoutTransitions::TRANSITION_SELECT_SHIPPING);
        $this->stateMachine->apply($cart, OrderCheckoutTransitions::GRAPH, OrderCheckoutTransitions::TRANSITION_SELECT_PAYMENT);
        $this->stateMachine->apply($cart, OrderCheckoutTransitions::GRAPH, OrderCheckoutTransitions::TRANSITION_COMPLETE);

        $this->entityManager->persist($cart);
        $this->entityManager->flush();
    }
}
