<html>

<head>
    <style>
        .outer {
            width: 100%;
            font-family: ui-sans-serif, system-ui, -apple-system, 'Segoe UI', sans-serif;
        }

        .body {
            background-color: #efefef;
        }

        .container {
            width: 600px;
        }

        .separator {
            line-height: 32px;
        }

        .content {
            border-radius: 6px;
            background-color: #fff;
            padding: 40px;
            text-align: left;
            font-size: 16px;
            color: #404040;
        }
    </style>
</head>

<body>
    <table class="outer">
        <tr>
            <td align="center" class="body">
                <table class="container">
                    <tr>
                        <td>
                            <div role="separator" class="separator">‌</div>
                            <table>
                                <tr>
                                    <td class="content">
                                        <p>
                                            Je hebt de volgende bestelling ontvangen!
                                        </p>
                                        <p style="font-weight: bold; color: #0093DD">
                                            Huurdatum:
                                            {{ Carbon\Carbon::parse($order->date_start)->format('d-m-Y') }} tot
                                            {{ Carbon\Carbon::parse($order->date_end)->format('d-m-Y') }}
                                        </p>

                                        <p style="margin: 0; padding: 0; font-weight: bold; font-size: 1.2rem">
                                            Jouw reservering #{{ $order->order_number }}
                                        </p>

                                        <table>
                                            <tbody>
                                                @foreach ($order->items as $item)
                                                    @if (!$item->parent_id && $item->quantity > 0)
                                                        <tr style="vertical-align: baseline !important;">
                                                            <td>
                                                                <p style="margin: 0;">
                                                                    @php
                                                                        $output = $item->quantity . 'x ';
                                                                        $output .= $item->product->name;

                                                                        $subItems = $order->items
                                                                            ->where('parent_id', $item->id)
                                                                            ->where('quantity', '>', 0);

                                                                        if ($subItems->count() > 0) {
                                                                            $output .= ' (';
                                                                            $ind = 0;
                                                                            foreach ($subItems as $key => $subItem) {
                                                                                $output .=
                                                                                    $subItem->quantity .
                                                                                    ' ' .
                                                                                    ($subItem->product->short_name ??
                                                                                        $subItem->product->name);
                                                                                if ($ind !== $subItems->count() - 1) {
                                                                                    $output .= ', ';
                                                                                }
                                                                                $ind++;
                                                                            }
                                                                            $output .= ')';
                                                                        }
                                                                    @endphp
                                                                    {{ $output }}
                                                                </p>

                                                                @if (isset($item->attributesValues) && $item->attributesValues->count() > 0)
                                                                    @php
                                                                        $attributes = [];
                                                                        foreach ($item->attributesValues as $value) {
                                                                            $name = $value->attribute->name;
                                                                            if (!isset($attributes[$name])) {
                                                                                $attributes[$name] = [];
                                                                            }
                                                                            $attributes[$name][] = $value->value;
                                                                        }
                                                                        $output = '';
                                                                        foreach ($attributes as $name => $values) {
                                                                            $output .= '<p style="margin: 0;">';
                                                                            $output .=
                                                                                $name .
                                                                                ': ' .
                                                                                implode(', ', $values) .
                                                                                ' ';
                                                                            $output .= '</p>';
                                                                        }
                                                                    @endphp
                                                                    <div style="margin-left: 20px;">
                                                                        {!! $output !!}
                                                                    </div>
                                                                @endif
                                                            </td>
                                                            <td style="text-align: right; width: 100px;">
                                                                <p style="text-wrap: nowrap; margin: 0;">
                                                                    {{ '€ ' . number_format($item->total, 2, ',', '.') }}
                                                                </p>
                                                            </td>
                                                        </tr>
                                                    @endif
                                                @endforeach
                                                {{-- bundles from order.bundles --}}
                                                @foreach ($order->bundles as $key => $bundle)
                                                    <tr style="vertical-align: baseline !important;">
                                                        <td>
                                                            <p style="margin: 0;">
                                                                @php
                                                                    $output = $bundle->quantity . 'x ';
                                                                    $output .= $bundle->bundle->full_name;

                                                                    $subItems = $bundle->bundle->products;

                                                                    if ($subItems->count() > 0) {
                                                                        $output .= ' (';
                                                                        $ind = 0;
                                                                        foreach ($subItems as $key => $subItem) {
                                                                            $output .=
                                                                                $bundle->quantity *
                                                                                    $subItem->pivot->quantity .
                                                                                ' ' .
                                                                                ($subItem->short_name ??
                                                                                    $subItem->name);
                                                                            if ($ind !== $subItems->count() - 1) {
                                                                                $output .= ', ';
                                                                            }
                                                                            $ind++;
                                                                        }
                                                                        $output .= ')';
                                                                    }
                                                                @endphp
                                                                {{ $output }}
                                                            </p>

                                                        </td>
                                                        <td style="text-align: right; width: 100px;">
                                                            <p style="text-wrap: nowrap; margin: 0;">
                                                                {{ '€ ' . number_format($bundle->total, 2, ',', '.') }}
                                                            </p>
                                                        </td>
                                                    </tr>
                                                @endforeach

                                                @if (isset($order->paymentMethod->cost) && $order->paymentMethod->cost > 0)
                                                    <tr>
                                                        <td>
                                                            @if (isset($order->paymentMethod->paymentMethod->name))
                                                                <p style="margin: 0;">1x
                                                                    {{ $order->paymentMethod->paymentMethod->name }}
                                                                </p>
                                                            @endif
                                                        </td>
                                                        <td style="text-align: right; width: 100px;">
                                                            <p style="margin: 0;">€
                                                                {{ number_format($order->paymentMethod->cost, 2, ',', '.') }}
                                                            </p>
                                                        </td>
                                                    </tr>
                                                @endif

                                                @if (isset($order->shippingMethod))
                                                    <tr>
                                                        <td>
                                                            @if (isset($order->shippingMethod->method->name))
                                                                <p style="margin: 0;">1x
                                                                    {{ $order->shippingMethod->method->name }}
                                                                </p>
                                                            @endif
                                                        </td>
                                                        <td style="text-align: right; width: 100px;">
                                                            <p style="margin: 0;">€
                                                                {{ number_format($order->shippingMethod->total, 2, ',', '.') }}
                                                            </p>
                                                        </td>
                                                    </tr>
                                                @endif
                                                @if (isset($order->coupons) && $order->coupons->count() > 0)
                                                    <tr>
                                                        <td>
                                                            <p style="margin: 0; ">1x Kortingscode
                                                                @php
                                                                    $output = '';

                                                                    if ($order->coupons->count() > 0) {
                                                                        $output .= " '";
                                                                        $ind = 0;
                                                                        foreach ($order->coupons as $key => $coupon) {
                                                                            $output .= $coupon->code;
                                                                            if ($ind !== $order->coupons->count() - 1) {
                                                                                $output .= ', ';
                                                                            }
                                                                            $ind++;
                                                                        }
                                                                        $output .= "'";
                                                                    }
                                                                @endphp
                                                                {{ $output }}
                                                            </p>
                                                        </td>
                                                        <td style="text-align: right; width: 100px;">
                                                            <p style="margin: 0;">
                                                                €
                                                                -{{ number_format($order->subtotal - $order->total, 2, ',', '.') }}
                                                            </p>
                                                        </td>
                                                    </tr>
                                                @endif
                                                <tr>
                                                    <td>
                                                        <p style="margin: 0 0 4px 0;"></p>
                                                    </td>
                                                </tr>

                                                <tr style="border-top: 1px solid rgb(210, 210, 210); margin-top: 4px;">
                                                    <td>
                                                        <p style="font-weight: bold; margin: 0;">Totaal</p>
                                                    </td>
                                                    <td style="text-align: right; width: 100px;">
                                                        <p style="margin: 0;">€
                                                            {{ number_format($order->total, 2, ',', '.') }}
                                                        </p>
                                                    </td>
                                                </tr>
                                            </tbody>
                                        </table>

                                        <br />

                                        <p style="font-weight: 500">
                                            Verzendmethode: {{ $order->shippingMethod->method->name }}
                                            <br />
                                            Betaalmethode: {{ $order->paymentMethod->paymentMethod->name }}
                                        </p>

                                        <table
                                            style="margin-left: 20px; display: flex; justify-content: space-between; align-items: start">
                                            <tr>
                                                <td style="padding: 0 10px 0px 0px">
                                                    <p style="font-weight: bold; padding: 0; margin: 0;">Factuuradres
                                                    </p>

                                                    <p>
                                                        {{ $order->billingCustomer->first_name }}
                                                        {{ $order->billingCustomer->last_name }}
                                                        <br />
                                                        {{ $order->billingCustomer->address_1 }}
                                                        {{ $order->billingCustomer->address_2 }}
                                                        <br />
                                                        {{ $order->billingCustomer->zipcode }}
                                                        {{ $order->billingCustomer->city }}
                                                        <br />
                                                        {{ $order->billingCustomer->phone }}
                                                        <br />
                                                        {{ $order->billingCustomer->email }}
                                                    </p>
                                                </td>
                                                <td>
                                                    <p style="font-weight: bold; padding: 0; margin: 0;">Verzendadres
                                                    </p>
                                                    <p>
                                                        {{ $order->shippingCustomer->first_name }}
                                                        {{ $order->shippingCustomer->last_name }}
                                                        <br />
                                                        {{ $order->shippingCustomer->address_1 }}
                                                        {{ $order->shippingCustomer->address_2 }}
                                                        <br />
                                                        {{ $order->shippingCustomer->zipcode }}
                                                        {{ $order->shippingCustomer->city }}
                                                        <br />
                                                        {{ $order->shippingCustomer->phone }}
                                                        <br />
                                                        {{ $order->shippingCustomer->email }}
                                                    </p>
                                                </td>
                                            </tr>
                                        </table>

                                        <br />

                                        @if (isset($order->shippingMethod->data) && isset($order->shippingMethod->data->sjoeff_pickup_point))
                                            <p style="font-weight: bold; padding: 0; margin: 0;">Post NL pickup point:
                                            </p>
                                            <p class="s3">
                                                {{ $order->shippingMethod->data->sjoeff_pickup_point->name }}
                                                <br />
                                                {{ $order->shippingMethod->data->sjoeff_pickup_point->address }}
                                                {{ $order->shippingMethod->data->sjoeff_pickup_point->house_number }}
                                                <br />
                                                {{ $order->shippingMethod->data->sjoeff_pickup_point->postal_code }}
                                                {{ $order->shippingMethod->data->sjoeff_pickup_point->city }}
                                            </p>
                                        @endif

                                    </td>
                                </tr>
                            </table>
                            <div role="separator" class="separator">‌</div>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>

</html>
