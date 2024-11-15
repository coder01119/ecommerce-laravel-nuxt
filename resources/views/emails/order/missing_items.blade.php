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
                                        <p>
                                            Wij hebben jouw pakketten terug ontvangen en gecontroleerd, helaas mist er een onderdeeltje!
                                        </p>
                                        <p>De volgende onderdelen hebben wij niet retour mogen ontvangen:</p>
                                        @foreach ($items as $item)
                                        <p>{{ $item['quantity'] }}x {{ $item['name'] }}</p>
                                        @endforeach
                                        <p>Graag ontvangen we bovenstaande artikelen zo spoedig mogelijk retour.</p>
                                        <p>Je kunt de onderdelen per post sturen met de volgende gegevens:</p>
                                        <p>Huurnu.nl</p>
                                        <p>A de Graaflaan 5</p>
                                        <p>2481KL Woubrugge</p>
                                        <p>Ordernummer: {{ $order->order_number }}</p>
                                        <p>Wij ontvangen graag een Track & Trace code van de zending, deze kun je als antwoord sturen op dit bericht.</p>
                                        <p>Wij hopen je hiermee voldoende te hebben geïnformeerd, mochten er nog vragen zijn dan horen wij het graag.</p>
                                        <p>
                                            Met vriendelijke groet,<br />
                                            Team Huurnu.nl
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
