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


<?php

use Carbon\Carbon;

// Get the reservation date
$date_start = Carbon::parse($order->date_start);
// 1 day before
$date_start = $date_start->subDays(1);
// If 1 day before of date_start is saturday or sunday, then the pickup date is friday
if ($date_start->format('l') == 'Saturday') {
    $date_start = $date_start->subDays(1);
} elseif ($date_start->format('l') == 'Sunday') {
    $date_start = $date_start->subDays(2);
}

?>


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
                                        <p>Beste {{ $order->shippingCustomer->first_name }},</p>

                                        <p> Je retourdatum komt in zicht; deze staat gepland op
                                            {{ $date_start->format('d-m-Y') }}.
                                        </p>

                                        <p>Plan deze terugbreng afspraak in via onderstaande link:
                                            <br />
                                            <a href="https://koalendar.com/e/afhalen-bij-huurbijdanieknl"
                                                target="_blank">https://koalendar.com/e/afhalen-bij-huurbijdanieknl</a>
                                        </p>

                                        <p>
                                            Wil je later retourneren?
                                            <br />
                                            → Neem dan even contact met ons op via 085-5055123 voor een extra huurdag
                                            (dit is 50% van de dagprijs).
                                        </p>

                                        <p>Heb je nog vragen? Dan kan je ons altijd direct bereiken op 085-5055123.</p>

                                        <p>Met vriendelijke groet,<br />Team Huurnu.nl</p>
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
