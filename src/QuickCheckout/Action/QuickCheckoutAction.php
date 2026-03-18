<?php

declare(strict_types=1);

namespace App\QuickCheckout\Action;

use App\QuickCheckout\Processor\QuickCheckoutProcessorInterface;
use Symfony\Component\HttpFoundation\RedirectResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\Session\Flash\FlashBagInterface;
use Symfony\Component\HttpKernel\Attribute\AsController;

#[AsController]
final readonly class QuickCheckoutAction
{
    public function __construct(
        private QuickCheckoutProcessorInterface $quickCheckoutProcessor,
    ) {
    }

    public function __invoke(Request $request): Response
    {
        $variantId = $request->request->get('variantId');

        $this->quickCheckoutProcessor->placeOrder((int) $variantId);

        /** @var FlashBagInterface $flashBag */
        $flashBag = $request->getSession()->getBag('flashes');
        $flashBag->add('success', 'Your order has been placed!');

        return new RedirectResponse($request->headers->get('referer'));
    }
}
