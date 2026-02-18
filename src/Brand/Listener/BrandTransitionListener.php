<?php

declare(strict_types=1);

namespace App\Brand\Listener;

use App\Brand\Entity\Brand;
use Sylius\Component\Mailer\Sender\SenderInterface;
use Symfony\Component\EventDispatcher\Attribute\AsEventListener;
use Symfony\Component\Workflow\Event\CompletedEvent;

#[AsEventListener(event: 'workflow.app_brand.completed.mark_premium', method: 'handleMarkPremium')]
#[AsEventListener(event: 'workflow.app_brand.completed.mark_supreme', method: 'handleMarkSupreme')]
#[AsEventListener(event: 'workflow.app_brand.completed.degrade', method: 'handleDegrade')]
final readonly class BrandTransitionListener
{
    public function __construct(private SenderInterface $sender)
    {
    }

    public function handleMarkPremium(CompletedEvent $event): void
    {
        /** @var Brand $brand */
        $brand = $event->getSubject();

        $this->sender->send('mark_premium_congratulations', [$brand->getEmail()], ['brand' => $brand]);
    }

    public function handleMarkSupreme(CompletedEvent $event): void
    {
        /** @var Brand $brand */
        $brand = $event->getSubject();

        $this->sender->send('mark_supreme_congratulations', [$brand->getEmail()], ['brand' => $brand]);
    }

    public function handleDegrade(CompletedEvent $event): void
    {
        /** @var Brand $brand */
        $brand = $event->getSubject();

        $this->sender->send('degrade_notification', [$brand->getEmail()], ['brand' => $brand]);
    }
}
