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
                                        <p>Beste {{ $order->shippingCustomer->first_name }}
                                            {{ $order->shippingCustomer->last_name }},</p>
                                        <p>
                                            Vandaag hebben we jouw reservering {{ $order->order_number }} ingepakt.
                                        </p>
                                        <p>Indien je nog geen afhaal afspraak gemaakt te hebben kan dat via onderstaande
                                            link:</p>
                                        <a href="https://koalendar.com/e/afhalen-bij-huurbijdanieknl"
                                            target="_blank">https://koalendar.com/e/afhalen-bij-huurbijdanieknl</a>

                                        <br />
                                        <br />

                                        <p>Let op: Wij zijn zaterdag en zondag gesloten.</p>
                                        <p>Wij wensen je alvast een geslaagde activiteit toe! </p>
                                        <p>Met vriendelijke groet,<br />Team HuurbijDaniek.nl</p>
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
