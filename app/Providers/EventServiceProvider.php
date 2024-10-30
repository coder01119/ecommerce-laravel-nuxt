<?php

namespace App\Providers;

use App\Events\WebhookLabelUpdate;
use App\Listeners\WebhookLabelUpdateNotification;
use App\Models\Coupon;
use App\Models\Customer;
use App\Models\Order;
use App\Models\OrderCoupon;
use App\Models\OrderItem;
use App\Models\OrderPaymentMethod;
use App\Models\OrderShipping;
use App\Models\OrderStatusHistory;
use App\Models\Quote;
use App\Observers\CouponObserver;
use App\Observers\CustomerObserver;
use App\Observers\OrderCouponObserver;
use App\Observers\OrderItemObserver;
use App\Observers\OrderObserver;
use App\Observers\OrderPaymentMethodObserver;
use App\Observers\OrderShippingObserver;
use App\Observers\OrderStatusHistoryObserver;
use App\Observers\QuoteObserver;
use Illuminate\Auth\Events\Registered;
use Illuminate\Auth\Listeners\SendEmailVerificationNotification;
use Illuminate\Foundation\Support\Providers\EventServiceProvider as ServiceProvider;
use Illuminate\Support\Facades\Event;

class EventServiceProvider extends ServiceProvider
{
    /**
     * The event to listener mappings for the application.
     *
     * @var array<class-string, array<int, class-string>>
     */
    protected $listen = [
        Registered::class => [
            SendEmailVerificationNotification::class,
        ],

        WebhookLabelUpdate::class => [
            WebhookLabelUpdateNotification::class
        ]
    ];

    /**
     * Register any events for your application.
     */
    public function boot(): void
    {
        Customer::observe(CustomerObserver::class);
        Order::observe(OrderObserver::class);
        OrderItem::observe(OrderItemObserver::class);
        OrderShipping::observe(OrderShippingObserver::class);
        OrderPaymentMethod::observe(OrderPaymentMethodObserver::class);
        OrderStatusHistory::observe(OrderStatusHistoryObserver::class);
        Quote::observe(QuoteObserver::class);
        Coupon::observe(CouponObserver::class);
        OrderCoupon::observe(OrderCouponObserver::class);
    }

    /**
     * Determine if events and listeners should be automatically discovered.
     */
    public function shouldDiscoverEvents(): bool
    {
        return false;
    }
}