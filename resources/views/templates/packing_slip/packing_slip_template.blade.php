<!DOCTYPE html
    PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml" xml:lang="nl" lang="nl">

<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <title>Packing Slip</title>
    <style type="text/css">
        * {
            margin: 0;
            padding: 0;
            text-indent: 0;
        }

        .s1 {
            color: black;
            font-family: "Times New Roman", serif;
            font-style: normal;
            font-weight: normal;
            text-decoration: none;
            font-size: 10pt;
        }

        .s2 {
            color: black;
            font-family: "Times New Roman", serif;
            font-style: normal;
            font-weight: normal;
            text-decoration: none;
            font-size: 10pt;
        }

        .s3 {
            color: black;
            font-family: "Arial Black", sans-serif;
            font-style: normal;
            font-weight: bold;
            text-decoration: none;
            font-size: 27pt;
        }

        p {
            color: black;
            font-family: "Arial Black", sans-serif;
            font-style: normal;
            font-weight: normal;
            text-decoration: none;
            font-size: 15pt;
            margin: 0pt;
        }

        .s4 {
            color: black;
            font-family: Arial, sans-serif;
            font-style: normal;
            font-weight: normal;
            text-decoration: none;
            font-size: 10.5pt;
        }

        .s5 {
            color: black;
            font-family: "Arial Black", sans-serif;
            font-style: normal;
            font-weight: normal;
            text-decoration: none;
            font-size: 16.5pt;
        }

        @media print {
            .visible-print {
                display: block !important;
            }

            .hidden-print {
                display: none !important;
            }
        }
    </style>
</head>


<?php
function renderReserveItemList($reserveList, $productCount)
{
    $reserveItems = [];

    foreach ($reserveList as $reserve) {
        if ($productCount >= $reserve['start_threshold'] && ($reserve['end_threshold'] === null || $productCount <= $reserve['end_threshold'])) {
            $rule = str_replace('n', $productCount, $reserve['rule']);
            $reserveCount = eval("return $rule;");
            $reserveItems[] = floor($reserveCount) . ' ' . $reserve['reserve_name'];
        }
    }

    return $reserveItems;
}

$totalItems = [];

// Add items
foreach ($order->items as $orderItem) {
    $totalItems[] = $orderItem;
}

// Add bundle items
foreach ($order->bundles as $bundle) {
    $bundleQuantity = $bundle->quantity;

    $bundle = $bundle->bundle;
    $bundleProducts = $bundle->products;

    foreach ($bundleProducts as $bundleProduct) {
        // Check if the product is already in the list
        $found = false;

        foreach ($totalItems as $orderItem) {
            if ($orderItem->product->id == $bundleProduct->id) {
                $orderItem->quantity += $bundleQuantity * $bundleProduct->pivot->quantity;
                $found = true;
                break;
            }
        }

        if (!$found) {
            $orderItem = new \stdClass();
            $orderItem->product = $bundleProduct;
            $orderItem->quantity = $bundleQuantity * $bundleProduct->pivot->quantity;

            $totalItems[] = $orderItem;
        }
    }
}

?>

<body>
    <div style="padding: 38px 77px 40px 77px;">

        <p class="s1">
        <table border="0" cellspacing="0" cellpadding="0" style="width: 100%;">
            <tr style="align-items: start;">
                <td style="width: 100%; padding-bottom: 9px;">
                    <img height="104" src="https://admin.huurbijdaniek.nl/images/logo.png" />
                </td>
                <td>
                    {!! DNS1D::getBarcodeHTML($order->order_number, 'C128', 2, 64) !!}
                </td>
                <td style="padding-left: 30px;">
                    {!! DNS1D::getBarcodeHTML($order->order_number . 'R', 'C128', 2, 64) !!}
                </td>
            </tr>
        </table>
        {{-- If date_start and date_end is different day, show the days --}}
        @if ($order->date_start && $order->date_end)
            @php
                $dateStart = \Carbon\Carbon::parse($order->date_start);
                $dateEnd = \Carbon\Carbon::parse($order->date_end);
                $diff = $dateStart->diffInDays($dateEnd);
            @endphp
            @if ($diff > 0)
                <p class="s1" style="padding-top: 11pt; font-weight: bold; text-indent: 0pt; text-align: right">
                    Huurdatum:
                    {{ Carbon\Carbon::parse($order->date_start)->format('d-m-Y') }} tot
                    {{ Carbon\Carbon::parse($order->date_end)->format('d-m-Y') }}
                </p>
            @endif
        @endif
        </p>
        <p class="s3"
            style="
        padding-top: 33px;
        text-indent: 0pt;
        line-height: 83%;
        text-align: left;
      ">
            Hee {{ $order->shippingCustomer->first_name }}, leuk dat je bij ons huurt!
        </p>
        <p
            style="
        padding-top: 20px;
        text-indent: 0pt;
        line-height: 33px;
        text-align: left;
        font-weight: bold;
      ">
            Voordat je de gehuurde spullen gaat gebruiken, check of je alles hebt
            ontvangen:
        </p>
        <div
            style="
            margin-top: 20px;
            border-top: 1px solid #cccccc;
            border-bottom: 1px solid #cccccc;
            padding: 0px 10pt 9pt 10pt;
        ">
            @foreach ($totalItems as $orderItem)
                {{-- Product Item --}}
                @if ($orderItem->product->packing_name && $orderItem->quantity > 0)
                    <p class="s4" style="padding-top: 11pt; text-indent: 0pt; text-align: left">
                        {{ $orderItem->quantity }} {{ $orderItem->product->packing_name }}
                    </p>
                @endif

                {{-- Product Reserve Items --}}
                <?php $reserveItems = renderReserveItemList($orderItem->product->reserveItems, $orderItem->quantity); ?>
                @foreach ($reserveItems as $reserveItem)
                    <p class="s4" style="padding-top: 11pt; text-indent: 0pt; text-align: left">
                        {{ $reserveItem }}
                    </p>
                @endforeach

                {{-- Product Item Attribute Values --}}
                @if (isset($orderItem->attributesValues) && $orderItem->attributesValues->count() > 0)
                    @php
                        $attributes = [];
                        foreach ($orderItem->attributesValues as $value) {
                            $name = $value->attribute->name;
                            if (!isset($attributes[$name])) {
                                $attributes[$name] = [];
                            }
                            $attributes[$name][] = $value->value;
                        }
                        $output = '';
                        foreach ($attributes as $name => $values) {
                            $output .= '<p class="s4" style="padding-top: 11pt; text-indent: 0pt; text-align: left">';
                            $output .= '1 ' . $name . ': ' . implode(', ', $values) . ' ';
                            $output .= '</p>';
                        }
                    @endphp
                    {!! $output !!}
                @endif

                {{-- Product Packing Items --}}
                @if ($orderItem->product->packingItems)
                    @foreach ($orderItem->product->packingItems as $packing_item)
                        @if ($packing_item->count > 0)
                            <p class="s4" style="padding-top: 11pt; text-indent: 0pt; text-align: left">
                                {{ $packing_item->count }} {{ $packing_item->name }}

                            </p>
                        @endif
                    @endforeach
                @endif
            @endforeach

            {{-- Shipping Method Packing Items --}}
            @foreach ($order->shippingMethod->method->packingItems as $item)
                @if ($item->count > 0)
                    <p class="s4" style="padding-top: 11pt; text-indent: 0pt; text-align: left">
                        {{ $item->count }} {{ $item->name }}
                    </p>
                @endif
            @endforeach
        </div>
        <p style="text-indent: 0pt; text-align: left"><br /></p>

        <p class="s5"
            style="
        padding-top: 4pt;
        padding-bottom: 2pt;
        text-indent: 0pt;
        text-align: right;
        font-weight: bold;
      ">
            {{ $order->order_number }}
        </p>
        <div style="border: 1px solid black; padding: 6pt">
            <table>
                <tr style="align-items: start;">
                    <td style="width: 100%;">
                        <p
                            style="
                            text-indent: 0pt;
                            text-align: left;
                            color: black;
                            font-family: 'Arial Black', sans-serif;
                            font-style: normal;
                            font-weight: bold;
                            text-decoration: none;
                            font-size: 13.5pt;
                        ">
                            € 20 terugverdienen?
                        </p>
                        <p
                            style="
                            padding-top: 6px;
                            text-indent: 0pt;
                            line-height: 140%;
                            text-align: left;
                            color: black;
                            font-family: Arial, sans-serif;
                            font-style: normal;
                            font-weight: normal;
                            text-decoration: none;
                            font-size: 9pt;
                        ">
                            Plaats een review via de bijgaande QR code met een leuke foto, van
                            het gebruik van onze set(s), die we op de website mogen
                            plaatsen.
                        </p>
                        <p
                            style="
                            text-indent: 0pt;
                            text-align: left;
                            color: #000005;
                            line-height: 140%;
                            font-family: Arial, sans-serif;
                            font-style: normal;
                            font-weight: normal;
                            text-decoration: none;
                            font-size: 9pt;
                        ">
                            Mail ons het resultaat, dan storten wij direct € 20 retour op je
                            rekening.
                        </p>
                    </td>
                    <td style="">
                        <img src="https://admin.huurbijdaniek.nl/images/qrcode.png" alt="QR Code" height="110"
                            width="110">
                    </td>
                </tr>
            </table>
        </div>

        @if ($order->shippingMethod->method->watermark)
            <div style="width: 100%; margin-top: -50px;">
                <p style="text-align: center; font-size: 90px; font-weight: bold; opacity: 0.3;">
                    {{ $order->shippingMethod->method->watermark }}
                </p>
            </div>
        @endif

        <br />
        <br />

        {{-- Want to show order_note when order(date_end - date_start) is more then 1 day. --}}
        {{-- @if ($order->date_start && $order->date_end)
            @php
                $dateStart = \Carbon\Carbon::parse($order->date_start);
                $dateEnd = \Carbon\Carbon::parse($order->date_end);
                $diff = $dateStart->diffInDays($dateEnd);
            @endphp
            @if ($diff > 1 || $order->shippingMethod->method->id == 2) --}}
        <div>
            <p
                style="
                        text-indent: 0pt;
                        text-align: left;
                        color: black;
                        font-family: 'Arial Black', sans-serif;
                        font-style: normal;
                        font-weight: bold;
                        text-decoration: none;
                        font-size: 13.5pt;
                    ">
                Opmerkingen:
            </p>
            <p class="s4" style="padding-top: 11pt; text-indent: 0pt; text-align: left">
                {{ $order->order_note }}
            </p>
        </div>
        {{-- @endif
        @endif --}}
    </div>
</body>

</html>
