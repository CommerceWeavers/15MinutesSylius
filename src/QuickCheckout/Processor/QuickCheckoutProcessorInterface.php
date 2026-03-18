<?php

declare(strict_types=1);

namespace App\QuickCheckout\Processor;

interface QuickCheckoutProcessorInterface
{
    public function placeOrder(int $variantId): void;
}
