<?php

declare(strict_types=1);

namespace App\Brand\Callback;

use App\Brand\Entity\Brand;
use Sylius\Component\Mailer\Sender\SenderInterface;

final readonly class BrandTransitionCallback
{
    public function __construct(private SenderInterface $sender)
    {
    }

    public function handleMarkPremium(Brand $brand): void
    {
        $this->sender->send('mark_premium_congratulations', [$brand->getEmail()], ['brand' => $brand]);
    }

    public function handleMarkSupreme(Brand $brand): void
    {
        $this->sender->send('mark_supreme_congratulations', [$brand->getEmail()], ['brand' => $brand]);
    }

    public function handleDegrade(Brand $brand): void
    {
        $this->sender->send('degrade_notification', [$brand->getEmail()], ['brand' => $brand]);
    }
}
