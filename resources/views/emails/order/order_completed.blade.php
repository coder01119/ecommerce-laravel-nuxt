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
    @if ($order->shippingMethod->shipping_method_id == 3)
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
                                            <h2>Er is een zending naar je onderweg! 🚛 </h2>

                                            <p>Beste {{ $order->shippingCustomer->first_name }}
                                                {{ $order->shippingCustomer->last_name }},</p>

                                            <p>
                                                Vandaag hebben we jouw reservering {{ $order->order_number }} meegeven
                                                aan
                                                onze koerier.
                                            </p>
                                            <p>
                                                De vervoerder zal jou voorzien van een Track & Trace code waarmee je de
                                                zending kunt volgen.
                                            </p>
                                            <p>
                                                Om jouw order goed te laten verlopen moet je de volgende punten goed in
                                                de
                                                gaten houden:
                                            </p>
                                            <h4>Levering</h4>
                                            <ul>
                                                <li>
                                                    <span style="font-weight: bold">Test na aankomst direct alle
                                                        artikelen uit,</span> zo kunnen we je op tijd
                                                    helpen met eventuele vragen of opmerkingen (wij zijn in het weekend
                                                    gesloten).
                                                </li>
                                                <li>Controleer of de materialen op de pakbon zijn meegeleverd.</li>
                                                <li>Liggen de materialen al ruim op tijd klaar bij een PostNL-punt? Haal
                                                    ze
                                                    gerust alvast op om uit te testen.</li>
                                            </ul>
                                            <h4>Retour sturen</h4>
                                            <ul>
                                                <li>Doe alle meegeleverde materialen weer netjes terug in de bak. Rol
                                                    kabels
                                                    weer netjes op zoals het is geleverd.</li>
                                                <li>Maak de bak klaar voor retourneren, dit is afhankelijk van de
                                                    gekozen
                                                    transportkeuze.<br />
                                                    Retourneren bij een PostNL-punt: wij hebben een retourlabel
                                                    meegestuurd
                                                    in het zwarte mapje. Plak deze over het oude verzendlabel heen en
                                                    breng
                                                    het pakket terug naar een PostNL-punt naar keuze.</li>
                                                <li>Maak de kist weer dicht met de meegeleverde tie-wraps.</li>
                                            </ul>
                                            <p>
                                                Wij wensen je alvast een geslaagde activiteit toe!
                                            </p>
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
    @elseif ($order->shippingMethod->shipping_method_id == 2)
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
                                            <h2>Bedankt voor het ophalen!🚛</h2>

                                            <p>Beste {{ $order->shippingCustomer->first_name }},</p>

                                            <p>Bedankt dat je vandaag je gehuurde producten hebt opgehaald.</p>

                                            <p>Om jouw order goed te laten verlopen moet je de volgende punten goed in
                                                de gaten houden:</p>

                                            <h4>Na het ophalen</h4>
                                            <ul>
                                                <li>Test na aankomst direct alle artikelen uit, zo kunnen we je op
                                                    tijd helpen met eventuele vragen of opmerkingen (wij zijn in het
                                                    weekend gesloten).</li>
                                                <li>Controleer of alle materialen op de pakbon zijn meegeleverd.</li>
                                            </ul>

                                            <h4>Retourneren</h4>
                                            <ul>
                                                <li>Doe alle meegeleverde materialen weer netjes terug in de bak. Rol
                                                    kabels weer netjes op zoals ze ook geleverd zijn.</li>
                                            </ul>

                                            <p>Binnen nu en 10 minuten krijg je een bericht om een terugbreng afspraak
                                                te maken.</p>
                                            <p>Wij wensen je alvast een geslaagde activiteit toe!</p>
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
    @else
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
                                            <h2>Er is een zending naar je onderweg! 🚛 </h2>

                                            <p>Beste {{ $order->shippingCustomer->first_name }}
                                                {{ $order->shippingCustomer->last_name }},</p>

                                            <p>
                                                Vandaag hebben we jouw reservering {{ $order->order_number }} gereed
                                                gemaakt.
                                            </p>
                                            <p>
                                                <a href="https://koalendar.com/e/afhalen-bij-huurbijdanieknl"
                                                    target="_blank">Maak hier een afhaal afspraak</a>
                                            </p>

                                            <p>
                                                Komen wij de reservering langs brengen de chauffeur neemt contact met
                                                jou op om een afspraak te maken.
                                            </p>
                                            <p>
                                                Om jouw order goed te laten verlopen moet je de volgende punten goed in
                                                de gaten houden:
                                            </p>

                                            <h4>Levering</h4>
                                            <ul>
                                                <li>
                                                    <span style="font-weight: bold">Test na aankomst direct alle
                                                        artikelen uit,</span> zo kunnen we je op tijd helpen met
                                                    eventuele vragen of opmerkingen (wij zijn in het weekend gesloten).
                                                </li>
                                                <li>Controleer of de materialen op de pakbon zijn meegeleverd.</li>
                                            </ul>

                                            <h4>Retourneren</h4>
                                            <ul>
                                                <li>
                                                    Doe alle meegeleverde materialen weer netjes terug in de bak. Rol
                                                    kabels weer netjes op zoals het is geleverd.
                                                </li>
                                                <li>
                                                    Maak de bak klaar voor retourneren, dit is afhankelijk van de
                                                    gekozen transportkeuze.<br />
                                                    Retourneren bij een PostNL-punt: wij hebben een retourlabel
                                                    meegestuurd in het zwarte mapje. Plak deze over het oude
                                                    verzendlabel heen en breng het pakket terug naar een PostNL-punt
                                                    naar keuze.
                                                </li>
                                                <li>Maak de kist weer dicht met de meegeleverde tie-wraps.</li>
                                            </ul>
                                            <p>
                                                Wij wensen je alvast een geslaagde activiteit toe!
                                            </p>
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
    @endif

</body>

</html>
