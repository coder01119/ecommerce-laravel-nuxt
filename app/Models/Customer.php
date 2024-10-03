<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Customer extends Model
{
    use HasFactory;

    protected $fillable = [
        'first_name',
        'last_name',
        'email',
        'address_1',
        'address_2',
        'city',
        'state',
        'phone',
        'zipcode',
        'country',
        'note',
        'company',
        'wefact_debtor_code'
    ];

    protected $appends = [
        'full_name',
        'full_address'
    ];

    protected function fullName(): Attribute
    {
        return new Attribute(
            get: fn() => $this->first_name . " " . $this->last_name
        );
    }

    protected function fullAddress(): Attribute
    {
        return new Attribute(
            get: fn() => $this->address_1 . ", " . (!empty($this->address_2) ? $this->address_2 . ", " : "") . $this->city . ", " . $this->state . ", " . $this->zipcode . ", " . $this->country
        );
    }

    public function billingOrders(): HasMany
    {
        return $this->hasMany(Order::class, "billing_customer_id");
    }

    public function shippingOrders(): HasMany
    {
        return $this->hasMany(Order::class, "shipping_customer_id");
    }
}
