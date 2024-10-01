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
                                        <h2>Je bestelling bij Huurnu.nl is ontvangen✅</h2>

                                        <p>Hallo {{ $order->billingCustomer->first_name }},</p>
                                        <p>
                                            <span style="font-weight: bold">
                                                Yes gelukt! Je reservering is geplaatst!
                                            </span>
                                            <br />
                                            Je hebt gereserveerd voor:
                                            <span style="font-weight: bold">
                                                {{ Carbon\Carbon::parse($order->date_start)->format('d-m-Y') }}
                                            </span>
                                        </p>

                                        <br />

                                        <p style="margin: 0;"><b>Jouw reservering {{ $order->order_number }}</b></p>

                                        <table>
                                            <tbody>
                                                @foreach ($order->items as $item)
                                                    @if (!$item->parent_id && $item->quantity > 0)
                                                        <tr>
                                                            <td>
                                                                <p style="margin: 0 0 5px 0;">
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
                                                            </td>
                                                        </tr>
                                                    @endif
                                                @endforeach

                                                {{-- Bundle from order.bundles --}}
                                                @foreach ($order->bundles as $bundle)
                                                    <tr>
                                                        <td>
                                                            <p style="margin: 0 0 5px 0;">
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
                                                    </tr>
                                                @endforeach
                                            </tbody>
                                        </table>

                                        <br />

                                        <?php
                                        $hasYoutubeUrl = false;
                                        foreach ($order->items as $item) {
                                            if (isset($item->product->youtube_url) && $item->product->youtube_url && $item->product->youtube_url !== 'null') {
                                                $hasYoutubeUrl = true;
                                                break;
                                            }
                                        }
                                        ?>

                                        <p>
                                            @if ($hasYoutubeUrl)
                                                Een video om je alvast voor te bereiden op je reservering.
                                            @endif

                                            @foreach ($order->items as $item)
                                                @if (isset($item->product->youtube_url) && $item->product->youtube_url && $item->product->youtube_url != 'null')
                                                    <a href="{{ $item->product->youtube_url }}" target="_blank">
                                                        {{ $item->product->youtube_url }}
                                                    </a>
                                                    <br />
                                                @endif
                                            @endforeach
                                        </p>

                                        <br />

                                        <p>De factuur kan je vinden in de bijlage van deze mail.</p>
                                        <p>Als er nog vragen zijn kan je ons altijd bereiken op 085-5055123.</p>
                                        <p>Met vriendelijke groet,</p>
                                        <p>Team Huurnu.nl</p>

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
