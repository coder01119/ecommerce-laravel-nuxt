<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;

class Order extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        "billing_customer_id",
        "shipping_customer_id",
        "date_start",
        "date_end",
        "status_id",
        "prev_status_id",
        "total",
        "subtotal",
        "order_number",
        "invoice_number",
        "order_note",
        "created_at",
        "ip_address",
        "origin",
        "shipment_id",
        "shipment_return_id"
    ];

    protected $with = [
        'status',
        'billingCustomer',
        'shippingCustomer',
        'items',
        'paymentMethod',
        'statusesHistory',
        'emailsHistory',
        "shippingMethod",
        "coupons",
        "wefactInvoices",
        "bundles"
    ];

    public function status(): BelongsTo
    {
        return $this->belongsTo(OrderStatus::class, "status_id");
    }

    public function labels(): HasMany
    {
        return $this->hasMany(Label::class, 'order_id');
    }

    public function shipments(): HasMany
    {
        return $this->hasMany(Shipment::class, 'order_id');
    }

    public function billingCustomer(): BelongsTo
    {
        return $this->belongsTo(Customer::class, "billing_customer_id");
    }

    public function shippingCustomer(): BelongsTo
    {
        return $this->belongsTo(Customer::class, "shipping_customer_id");
    }

    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class, "order_id");
    }

    public function bundles(): HasMany
    {
        return $this->hasMany(OrderBundle::class, "order_id");
    }

    public function wefactInvoices(): HasMany
    {
        return $this->hasMany(WefactInvoice::class, "order_id");
    }

    public function shippingMethod(): HasOne
    {
        return $this->hasOne(OrderShipping::class, "order_id");
    }

    public function paymentMethod(): HasOne
    {
        return $this->hasOne(OrderPaymentMethod::class, "order_id");
    }

    public function statusesHistory(): HasMany
    {
        return $this->hasMany(OrderStatusHistory::class, "order_id")->orderBy("created_at", "DESC");
    }

    public function notes(): HasMany
    {
        return $this->hasMany(OrderNote::class, "order_id")->orderBy("created_at", "DESC");
    }

    public function emailsHistory(): HasMany
    {
        return $this->hasMany(OrderEmailHistory::class, "order_id");
    }

    public function woocommerceOrder(): HasOne
    {
        return $this->hasOne(WoocommerceOrder::class, "order_id");
    }

    public function coupons(): BelongsToMany
    {
        return $this->belongsToMany(Coupon::class, "order_coupons");
    }

    public function packageItems(): HasMany
    {
        return $this->hasMany(PackageItem::class, "order_id");
    }
}