<?php

namespace App\Listeners;

use App\Events\OrderDelivered;
use App\Services\NotificationService;
use Illuminate\Contracts\Queue\ShouldQueue;

class SendDeliveryNotification implements ShouldQueue
{
    /**
     * Create the event listener.
     */
    public function __construct(
        private NotificationService $notificationService
    ) {}

    /**
     * Handle the event.
     */
    public function handle(OrderDelivered $event): void
    {
        $this->notificationService->sendDeliveryNotification($event->delivery);
    }
}
