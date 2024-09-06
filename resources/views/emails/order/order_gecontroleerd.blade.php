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
                                        <p>Hallo, {{ $order->billingCustomer->first_name }}</p>


                                        <p>Ik heb de gehuurde spullen terug ontvangen, dankjewel daarvoor. Ik hoop dat
                                            het
                                            feest leuk is geweest en dat alles goed is gegaan.</p>

                                        <p>Persoonlijk zou ik het erg leuk vinden als je bij ons een review achterlaat.
                                            Bijvoorbeeld over hoe je onze service hebt ervaren en of je het zou aanraden
                                            aan
                                            iemand anders. Op deze manier kan ik mijn volgende klanten een indruk geven
                                            over
                                            hoe jij het hebt ervaren.</p>

                                        <p>Je kan een review achterlaten via deze link:<br />
                                            <a href="https://www.huren.nl/m8425/huurnu-nl#write-review-form-container-anchor"
                                                target="_blank" rel="noopener noreferrer">
                                                https://www.huren.nl/m8425/huurnu-nl#write-review-form-container-anchor
                                            </a>
                                        </p>

                                        <p>Met vriendelijke groet,<br />
                                            Team Huurnu.nl<br />
                                            Daniek de Groot</p>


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
