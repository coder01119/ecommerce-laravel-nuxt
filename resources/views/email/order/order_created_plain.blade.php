Hallo {{ $order->shippingCustomer->first_name }},

Bedankt voor je bestelling. Hij staat in de wacht tot we bevestigen dat de betaling is ontvangen.

Onze bankgegevens
Madebydaniek:
- Bank: Knab
- IBAN: NL29KNAB025967330

Jouw reserverlng #{{ $order->order_number }}

{{ $order->items->map(function ($item) use ($order) {
        if (!$item->product->parent_id) {
            $subItems = $order->items->filter(function ($subItem) use ($item) {
                return $subItem->product->parent_id === $item->product->id;
            });
            $subItemsText = $subItems->map(function ($subItem) {
                    return $subItem->quantity . ' ' . $subItem->product->name;
                })->implode(', ');

            return $item->quantity .
                'x ' .
                $item->product->name .
                ' (' .
                $subItemsText .
                ') - € ' .
                number_format($item->total, 2, ',', '.');
        }
    })->implode("\n") }}

Alvast een video om je voor te bereiden op je reserverlng
https://youtu.be/eylJKVyvbws

Factuuradres:
{{ $order->billingCustomer->first_name }} {{ $order->billingCustomer->last_name }}
{{ $order->billingCustomer->address_1 }} {{ $order->billingCustomer->address_2 }}
{{ $order->billingCustomer->zipcode }} {{ $order->billingCustomer->city }}

{{ $order->billingCustomer->phone }} {{ $order->billingCustomer->email }}
