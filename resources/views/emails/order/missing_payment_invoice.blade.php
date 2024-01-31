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
                                            Een tijdje terug hebben wij een factuur gestuurd voor reserveringsnummer
                                            {{ $order->order_number }}.
                                        </p>
                                        <p>Helaas hebben wij nog geen betaling van dit bedrag mogen ontvangen.</p>
                                        <p>Wij hebben de factuur bijgevoegd in deze email.</p>
                                        <p>Wij horen graag van u!</p>
                                        <p>Met vriendelijke groet,</p>
                                        <p>
                                            Daniek de Groot<br />
                                            Team HuurbijDaniek.nl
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
