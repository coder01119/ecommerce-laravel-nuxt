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
                                        <p>Beste {{ $order->shippingCustomer->first_name }},</p>
                                        <p>Bedankt voor je interesse in onze Lasergame producten.<br />
                                            Uiteindelijk ben je doorgestuurd naar de winkelmand maar heb je niet
                                            gereserveerd.<br />
                                            Heb je misschien nog vragen waar ik je mee veder kan helpen?<br />
                                            Zo niet en wil je toch wel reserveren kan dat via deze link:
                                            <a href="https://huurbijdaniek.nl/lasergame-huren" target="_blank">
                                                https://huurbijdaniek.nl/lasergame-huren
                                            </a>
                                        </p>

                                        <br />
                                        <br />

                                        <p>Hoor graag van je!</p>

                                        <br />
                                        <br />
                                        <p>
                                            Met vriendelijke groet,<br />
                                            Eigenaar HuurbijDaniek.nl<br />
                                            Daniek de Groot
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
