Hallo {{ $order->shippingCustomer->first_name }},

Yes gelukt! Je reservering is geplaatst!

Je hebt gereserveerd voor: {{ \Carbon\Carbon::now()->format('d-m-Y') }}

Jouw reserverlng {{ $order->order_number }}

@foreach ($order->items as $item)
    @if (!$item->product->parent_id)
        {{ $item->quantity }} × {{ $item->product->name }}
        @foreach ($order->items as $subItem)
            @if ($subItem->product->parent_id === $item->product->id)
                {{ $subItem->quantity }} {{ $subItem->product->name }}
            @endif
        @endforeach
        € {{ number_format($item->total, 2, ',', '.') }}
    @endif
@endforeach

De factuur kan je vinden in de bijlage van deze mail.
Als er nog vragen zijn kan je ons altijd bereiken op 085-0600996.
Met vriendelijke groet,
Team HuurbijDaniek
