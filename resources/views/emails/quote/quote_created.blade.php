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
                                        <h2>Jouw persoonlijke offerte ✅</h2>

                                        <p>Beste {{ $quote->first_name }},</p>
                                        <p>
                                            Bedankt voor je offerte aanvraag voor
                                            {{ \Carbon\Carbon::now()->format('d-m-Y') }}
                                        </p>

                                        <p>In de bijlage kun je onze offerte vinden.</p>

                                        <p>
                                            Je kan de offerte accepteren via de ze link:
                                            <a href="{{ $quote->category->order_website_url . '?quote_id=' . $quote->id . '&quote_token=' . $quote->token }}"
                                                target="_blank">
                                                Accepteer de offerte
                                            </a>
                                        </p>

                                        <p>
                                            Wil je deze toch nog iets aanpassen?
                                            <a href="{{ 'https://huurnu.nl/quote/adjust?quote_id=' . $quote->id . '&quote_token=' . $quote->token }}"
                                                target="_blank">
                                                Offerte zelf aanpassen
                                            </a>
                                        </p>

                                        <p>Dit betreft geen reservering, de artikelen zijn beschikbaar zo lang de
                                            voorraad strekt,
                                            <span style="font-weight: bold">
                                                wacht dus niet te lang.
                                            </span>
                                        </p>

                                        <p>Je hebt een offerte aangevraagd voor: </p>

                                        <table>
                                            <tbody>
                                                @foreach ($quote->products as $item)
                                                    @if (!$item->product->parent_id && $item->quantity > 0)
                                                        <tr>
                                                            <td>
                                                                <p style="margin: 0 0 5px 0;">
                                                                    @php
                                                                        $output = $item->quantity . 'x ';
                                                                        $output .= $item->product->name;

                                                                        $subItems = $quote->products
                                                                            ->where(
                                                                                'product.parent_id',
                                                                                $item->product->id,
                                                                            )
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
                                            </tbody>
                                        </table>

                                        <br />

                                        <p>Als je nog vragen hebt over onze producten of diensten, kan je altijd contact
                                            opnemen via 085-0600996.</p>

                                        <p>
                                            Met vriendelijke groet,<br />
                                            Team HuurNu.nl
                                        </p>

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
