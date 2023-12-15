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

        p,
        a {
            font-size: 14px;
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
                                        <p>Hallo {{ $order->shippingCustomer->first_name }},</p>
                                        <p>
                                            Bedankt voor je bestelling. Hij staat in de wacht tot we bevestigen dat de
                                            betagling is ontvangen.
                                        </p>

                                        <h3 style="color: #0093DD;">Onze bankgegevens</h3>

                                        <h3 style="margin: 0px;">Madebydaniek:</h3>
                                        <ul>
                                            <li>
                                                <p style="margin:0;">Bank: <b>Knab</b></p>
                                            </li>
                                            <li>
                                                <p style="margin:0;">IBAN: <b>NL29KNAB025967330</b></p>
                                            </li>
                                        </ul>

                                        <p style="margin: 0;"><b>Jouw reserverlng #{{ $order->order_number }}</b></p>

                                        <table>
                                            <tbody>
                                                @foreach ($order->items as $item)
                                                    @if (!$item->product->parent_id)
                                                        <tr>
                                                            <td>
                                                                <p style="margin: 0 0 5px 0">
                                                                    {{ $item->quantity }}<small>&times;</small>
                                                                    {{ $item->product->name }}
                                                                    (@foreach ($order->items as $subItem)
                                                                        @if ($subItem->product->parent_id === $item->product->id)
                                                                            {{ $subItem->quantity }}
                                                                            {{ $subItem->product->name }}
                                                                        @endif
                                                                    @endforeach)
                                                                </p>
                                                            </td>
                                                            <td style="text-align: right; width: 100px;">
                                                                <p style="text-wrap: nowrap; margin: 0;">
                                                                    {{ '€ ' . number_format($item->total, 2, ',', '.') }}
                                                                </p>
                                                            </td>
                                                        </tr>
                                                    @endif
                                                @endforeach
                                            </tbody>
                                        </table>

                                        <div>
                                            <p>
                                                <b>Alvast eeen video om je voor te bereiden op je reserverlng</b>
                                            </p>
                                            <a href="https://youtu.be/eylJKVyvbws" target="_blank">
                                                https://youtu.be/eylJKVyvbws
                                            </a>
                                        </div>
                                        {{-- \
                                        <div style="margin-top: 20px;">
                                            <img src="{{ $message->embed($barcodePath) }}">
                                            <div style="width: 158px; text-align: center;">
                                                {{ $order->order_number }}
                                            </div>
                                        </div> --}}


                                        <div style="padding-left: 30px;">
                                            <h3>Factuuradres</h3>
                                            <p style="margin: 0; font-style: italic;">
                                                {{ $order->billingCustomer->first_name }}
                                                {{ $order->billingCustomer->last_name }}
                                            </p>
                                            <p style="margin: 0; font-style: italic;">
                                                {{ $order->billingCustomer->address_1 }}
                                                {{ $order->billingCustomer->address_2 }}
                                            </p>
                                            <p style="margin: 0; font-style: italic;">
                                                {{ $order->billingCustomer->zipcode }}
                                                {{ $order->billingCustomer->city }}
                                            </p>

                                            <br />

                                            <p style="margin: 0; font-style: italic;">
                                                {{ $order->billingCustomer->phone }}
                                                {{ $order->billingCustomer->email }}
                                            </p>
                                        </div>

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
