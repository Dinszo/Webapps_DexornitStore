<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\Event;
use App\Models\SocialMedia;
use App\Events\OrderCreated;
use App\Events\PaymentSuccessful;
use App\Events\OrderDelivered;
use App\Listeners\SendOrderConfirmation;
use App\Listeners\ProcessAutoDelivery;
use App\Listeners\SendDeliveryNotification;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void {}

    public function boot(): void
    {
        // Register event listeners
        Event::listen(OrderCreated::class, SendOrderConfirmation::class);
        Event::listen(PaymentSuccessful::class, ProcessAutoDelivery::class);
        Event::listen(OrderDelivered::class, SendDeliveryNotification::class);

        // Share active social media to all views (used in footer & contact)
        View::composer('*', function ($view) {
            if (!isset($view->getData()['socialMedia'])) {
                try {
                    $view->with('socialMedia', SocialMedia::where('is_active', true)->get());
                } catch (\Exception $e) {
                    $view->with('socialMedia', collect([]));
                }
            }
        });
    }
}
