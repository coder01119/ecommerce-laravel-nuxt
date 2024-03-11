<!DOCTYPE html
    PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml" xml:lang="nl" lang="nl">

<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <title>Invoice</title>
    <style type="text/css">
        * {
            margin: 0;
            padding: 0;
            text-indent: 0;

            color: black;
            font-family: Arial, sans-serif;
            font-style: normal;
            font-weight: lighter;
            text-decoration: none;
            font-size: 9pt;
        }

        .flex {
            display: flex;
        }

        .items-center {
            align-items: center;
        }

        .justify-end {
            justify-content: end;
        }

        .text-right {
            text-align: right;
        }

        p {
            padding: 2px 0px 2px 0px;
            text-indent: 0pt;
            text-align: left;
        }

        /* Item Table */
        #items-table {
            border-collapse: collapse;
            margin-top: 10px;
            width: 100%;
            margin-top: 13px;
        }

        #items-table thead {
            line-height: 12pt;
            text-align: "left";
            border-bottom-style: solid;
            border-bottom-width: 1pt;
            border-color: black;
        }

        #items-table thead tr th {
            padding: 4px 3px 4px 3px;
        }

        .border-bottom {
            border-bottom-style: solid;
            border-bottom-width: 1pt;
            border-bottom-color: #cccccc;
        }

        #items-table tbody tr td {
            padding: 6px 3px 6px 3px;
        }

        #items-table tbody tr td p {
            padding: 4px 0px 4px 0px;
        }

        /* Calculator Table */
        #calculate-table {
            width: 190px;
            border-collapse: collapse;
        }

        #calculate-table tbody tr {
            border-top-style: solid;
            border-top-width: 1pt;
            border-top-color: #cccccc;
            border-bottom-style: solid;
            border-bottom-width: 1pt;
            border-bottom-color: #cccccc;
        }

        #calculate-table tbody tr td {
            padding: 6px;
        }

        .a,
        a {
            color: black;
            font-family: Arial, sans-serif;
            font-style: normal;
            font-weight: normal;
            text-decoration: none;
            font-size: 9pt;
        }

        .s1 {
            color: black;
            font-family: "Arial Black", sans-serif;
            font-style: normal;
            font-weight: bold;
            text-decoration: none;
            font-size: 10pt;
        }

        .s2 {
            color: black;
            font-family: "Arial Black", sans-serif;
            font-style: normal;
            font-weight: bold;
            text-decoration: none;
            font-size: 16pt;
        }

        .s3 {
            color: black;
            font-family: "Arial Black", sans-serif;
            font-style: normal;
            font-weight: bold;
            text-decoration: none;
            font-size: 9pt;
        }

        table,
        tbody {
            margin: 0;
            vertical-align: top;
            overflow: visible;
        }
    </style>
</head>

<body>
    <?php
    function calculateDiffDate($date, $diff)
    {
        $updatedDate = strtotime("$date $diff days");

        if ($diff != 0) {
            while (date('w', $updatedDate) == 0) {
                if ($diff > 0) {
                    $updatedDate = strtotime('+1 day', $updatedDate);
                } elseif ($diff < 0) {
                    $updatedDate = strtotime('-1 day', $updatedDate);
                }
            }
        }

        return date('d F Y', $updatedDate);
    }
    ?>

    <div style="padding: 37px 75px 37px 75px;">
        <table style="width: 100%">
            <tr>
                <td style="width: 385px;">
                    <img src="https://admin.huurbijdaniek.nl/build/images/logo-dark.png" class="card-logo" alt=""
                        width="362" height="95" />
                </td>
                <td>
                    <p class="s1">Huurbijdaniek.nl</p>
                    <p>A de Graaflaan 5</p>
                    <p>2481KL Woubrugge</p>
                    <p>Telefoonnummer: 085-0600 996</p>
                    <p>
                        <a href="mailto:Klantenservice@huurbijdaniek.nl" class="a" target="_blank">E-mail: </a>
                        <a href="mailto:Klantenservice@huurbijdaniek.nl"
                            target="_blank">Klantenservice@huurbijdaniek.nl</a>
                    </p>
                </td>
            </tr>
        </table>
        <br />
        <br />
        <br />
        <table style="width: 100%">
            <tr>
                <td style="width: 385px;">
                    <p>
                        {{ $order->billingCustomer->company }}
                    </p>
                    <p>
                        {{ $order->billingCustomer->first_name }}
                        {{ $order->billingCustomer->last_name }}
                    </p>
                    <p>
                        {{ $order->billingCustomer->address_1 }}
                        {{ $order->billingCustomer->address_2 }}
                    </p>
                    <p>
                        {{ $order->billingCustomer->zipcode }}
                        {{ $order->billingCustomer->city }}
                    </p>
                    <p>
                        Telefoonnummer:
                        {{ $order->billingCustomer->phone }}
                    </p>
                    <p>
                        E-mailadres:
                        <a href="mailto:suzanvanginkel@yahoo.com" target="_blank"
                            style="margin:0; padding:0; margin-left: -4px;">
                            {{ $order->billingCustomer->email }}
                        </a>
                    </p>
                </td>
                <td>
                    <table>
                        <tr>
                            <td>
                                <p>Kvk:</p>
                            </td>
                            <td>
                                <p>76785092</p>
                            </td>
                        </tr>
                        <tr>
                            <td>
                                <p>Btw:</p>
                            </td>
                            <td>
                                <p>Nl003113540B58</p>
                            </td>
                        </tr>
                        <tr>
                            <td>
                                <p>IBAN:
                            </td>
                            <td>
                                <p>NL29 KNAB 0259 8673 30</p>
                            </td>
                        </tr>
                        <tr><br /></tr>
                        <tr>
                            <td>
                                <p>Ordernummer: &nbsp;&nbsp;&nbsp;</p>
                            </td>
                            <td>
                                <p> {{ $order->order_number }}</p>
                            </td>
                        </tr>
                        <tr>
                            <td>
                                <p>Factuurdatum:</p>
                            </td>
                            <td>
                                <p> {{ $order->created_at->format('d F Y') }}</p>
                            </td>
                        </tr>
                    </table>
                </td>
            </tr>
        </table>

        <br />
        <br />
        <p class="s2">FACTUUR #{{ $order->invoice_number }}</p>
        <table id="items-table">
            <thead>
                <tr>
                    <th style="width: 14pt"></th>
                    <th>
                        <p class="s3">Omschrijving</p>
                    </th>
                    <th style="width: 50pt">
                        <p class="s3">Bedrag</p>
                    </th>
                    <th style="width: 40pt">
                        <p class="s3">Totaal</p>
                    </th>
                    <th style="width: 40pt">
                        <p class="s3 text-right">Btw</p>
                    </th>
                </tr>
            </thead>
            <tbody>
                @foreach ($order->items as $item)
                    @if (!$item->parent_id)
                        <tr class="border-bottom">
                            <td>
                                <p>1</p>
                            </td>
                            <td>
                                <p>
                                    @php
                                        $output = '';
                                        $output .= $item->product->name;

                                        $subItems = $order->items
                                            ->where('product.parent_id', $item->product->id)
                                            ->where('quantity', '>', 0);

                                        if ($subItems->count() > 0) {
                                            $output .= ' (';
                                            $ind = 0;
                                            foreach ($subItems as $key => $subItem) {
                                                $output .=
                                                    $subItem->quantity .
                                                    ' ' .
                                                    ($subItem->product->short_name ?? $subItem->product->name);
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
                                            $output .= $name . ': ' . implode(', ', $values) . ' ';
                                            $output .= '</p>';
                                        }
                                    @endphp
                                    <div>
                                        {!! $output !!}
                                    </div>
                                @endif
                            </td>
                            <td>
                                <p>€ {{ number_format($item->total, 2, ',', '.') }}</p>
                            </td>
                            <td>
                                <p>€ {{ number_format($item->total, 2, ',', '.') }}</p>
                            </td>
                            <td>
                                <p class="text-right">21%</p>
                                {{-- <p class="text-right">
                                    {{ ceil(($item->tax_total * 100) / $item->total) }}%
                                </p> --}}
                            </td>
                        </tr>
                    @endif
                @endforeach
                @if (isset($order->shippingMethod))
                    <tr>
                        <td>
                            <p>1</p>
                        </td>
                        <td>
                            @if (isset($order->shippingMethod->method->name))
                                <p>
                                    {{ $order->shippingMethod->method->name }}
                                </p>
                            @endif
                        </td>
                        <td>
                            <p>€ {{ number_format($order->shippingMethod->total, 2, ',', '.') }}</p>
                        </td>
                        <td>
                            <p>€ {{ number_format($order->shippingMethod->total, 2, ',', '.') }}</p>
                        </td>
                        <td>
                            <p class="text-right">21%</p>
                            {{-- @if ($order->shippingMethod->total > 0)
                                <p class="text-right">
                                    {{ ceil(($order->shippingMethod->tax_total * 100) / $order->shippingMethod->total) }}%
                                </p>
                            @else --}}
                        </td>
                    </tr>
                @endif
                @if (isset($order->coupons) && $order->coupons->count() > 0)
                    <tr>
                        <td>
                            <p>1</p>
                        </td>
                        <td>
                            <p>
                                @foreach ($order->coupons as $coupon)
                                    {{ $coupon->code }}
                                @endforeach
                            </p>
                        </td>
                        <td>
                        </td>
                        <td>
                            <p>€ -{{ number_format($order->subtotal - $order->total, 2, ',', '.') }}</p>
                        </td>
                        <td>
                        </td>
                    </tr>
                @endif
            </tbody>
        </table>

        <br />

        <div style="text-align: right; height: 80px;">
            <table id="calculate-table" style="float: right;">
                <tbody>
                    <tr>
                        <td class="s3">Subtotaal:</td>
                        <td class="s4 text-right">
                            €{{ number_format($order->total / 1.21, 2, ',', '.') }}
                        </td>
                    </tr>
                    <tr>
                        <td class="s3">BTW:</td>
                        <td class="s4 text-right">
                            €{{ number_format(($order->total * 0.21) / 1.21, 2, ',', '.') }}
                        </td>
                    </tr>
                    <tr style="border-top: 2px solid black;">
                        <td class="s3">Totaal:</td>
                        <td class="s3 text-right">
                            €{{ number_format($order->total, 2, ',', '.') }}
                        </td>
                    </tr>
                    <tr style="height: 21pt;">
                        <td class="s3">Borg:</td>
                        <td class="s4 text-right">€ 0,00</td>
                    </tr>
                </tbody>
            </table>
        </div>

        <br />
        <br />
        <br />

        {{-- <div style="page-break-after: always"></div> --}}

        <table style="margin-top: 30px;">
            <tr>
                <td style="width: 50%; padding-right: 40px;">
                    <p style="color: #0093dd; font-size: 18px; font-weight: 700;">Verwachte planning:</p>
                    <br />
                    <div style="border-left: 4px solid #0093dd; padding: 3px 0px 3px 15px;">
                        <p style="color: #bfbfbf;">Uiterlijke levering bij het Post NL punt (vaak eerder)</p>
                        @if (isset($order->shippingMethod->method->amount_days_before))
                            <p>
                                {{ calculateDiffDate($order->date_start, -$order->shippingMethod->method->amount_days_before) }}
                            </p>
                        @endif
                    </div>
                    <br />
                    <div style="border-left: 4px solid #00b900; padding: 3px 0px 3px 15px;">
                        <p style="color: #bfbfbf;">Jouw huurdatum</p>
                        <p>{{ calculateDiffDate($order->date_start, 0) }}</p>
                    </div>
                    <br />
                    <div style="border-left: 4px solid #0093dd; padding: 3px 0px 3px 15px;">
                        <p style="color: #bfbfbf;">Retour sturen via Post NL punt</p>
                        @if (isset($order->shippingMethod->method->amount_days_after))
                            <p>{{ calculateDiffDate($order->date_end, $order->shippingMethod->method->amount_days_after) }}
                            </p>
                        @endif
                    </div>
                </td>
                <td style="width: 50%;">
                    @if (isset($order->shippingMethod->data) && isset($order->shippingMethod->data->sjoeff_pickup_point))
                        <p style="color: #0093dd; font-size: 18px; font-weight: 700;">Verwachte bezorgadres:</p>
                        <br />
                        <table style="width: 100%">
                            <tr>
                                <td style="width: 245px;">
                                    <div style="border-left: 4px solid #f9af00; padding: 3px 0px 3px 15px;">
                                        <p class="s3">
                                            {{ $order->shippingMethod->data->sjoeff_pickup_point->name }}
                                        </p>
                                        <p>
                                            {{ $order->shippingMethod->data->sjoeff_pickup_point->address }}
                                            {{ $order->shippingMethod->data->sjoeff_pickup_point->house_number }}
                                        </p>
                                        <p>
                                            {{ $order->shippingMethod->data->sjoeff_pickup_point->postal_code }}
                                            {{ $order->shippingMethod->data->sjoeff_pickup_point->city }}
                                        </p>
                                    </div>
                                </td>
                                <td style="text-align: right;">
                                    <img src="https://cdn.iconscout.com/icon/free/png-512/free-postnl-1-283439.png?f=webp&w=256"
                                        alt="" height="65" />
                                </td>
                            </tr>
                        </table>
                        <br />
                        <div>
                            <p>Track & trace wordt verstuurd naar:</p>
                            <p>{{ $order->shippingCustomer->email }}</p>
                        </div>
                    @endif
                </td>
            </tr>
        </table>


        <br />
        <br />
        <br />

        <div class="mt-5 mb-5">
            <p
                style="
            border: 3px solid #ffc000;
            border-radius: 30px;
            padding: 8px 14px 8px 14px;
          ">
                Let op!: Er kan worden afgeweken van deze planning. Indien nodig
                communiceren wij dit met de klant.
            </p>
        </div>
        <br />
        <br />
        <br />

        <div>
            <p style="color: #0093dd; font-size: 18px; font-weight: 700">
                Opmerkingen:
            </p>

            <p class="s4" style="padding-top: 11pt; text-indent: 0pt; text-align: left">
                {{ $order->order_note }}
            </p>
        </div>
        <br />
        <br />
        <br />
    </div>
</body>

</html>
