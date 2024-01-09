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
                                        <p style="font-weight: bold;">
                                            Yes gelukt! Je reservering is geplaatst!
                                        </p>
                                        <p>
                                            Je hebt gereserveerd voor:
                                            <span style="font-weight: bold">
                                                {{ \Carbon\Carbon::now()->format('d-m-Y') }}
                                            </span>
                                        </p>

                                        <br />

                                        <p style="margin: 0;"><b>Jouw reserverlng {{ $order->order_number }}</b></p>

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

                                        <br />

                                        <p>De factuur kan je vinden in de bijlage van deze mail.</p>
                                        <p>Als er nog vragen zijn kan je ons altijd bereiken op 085-0600996.</p>
                                        <p>Met vriendelijke groet,</p>
                                        <p>Team HuurbijDaniek</p>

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
