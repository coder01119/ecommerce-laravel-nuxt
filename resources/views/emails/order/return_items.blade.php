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
                                        <p>
                                            Beste {{ $order->billingCustomer->first_name }}, <br />
                                            Hopelijk is het allemaal gelukt met de gehuurde spullen en hebben jullie je
                                            enorm vermaakt. <br />
                                            <span style="font-weight: bold">Vandaag is de dag om de gehuurde spullen te
                                                retourneren!
                                            </span>
                                        </p>

                                        <p>
                                            <span style="font-weight: bold">
                                                Heb je de spullen bij een PostNL-punt opgehaald?
                                            </span>
                                            <br />
                                            → Zorg dan dat je het complete pakket vanmiddag om 17:00 uur inlevert bij
                                            hetzelfde of een willekeurig PostNL-punt. Het retourlabel zit in het mapje
                                            van de instructies.
                                        </p>

                                        <p>
                                            <span style="font-weight: bold">
                                                Heb je de box bij ons op locatie opgehaald?
                                            </span>
                                            <br />
                                            → Graag voordat je komt een terugbreng afspraak plannen in onze agenda, dit
                                            kan via onderstaande link:
                                            <a href="https://koalendar.com/e/afhalen-bij-huurbijdanieknl"
                                                target="_blank">https://koalendar.com/e/afhalen-bij-huurbijdanieknl</a>
                                        </p>

                                        <p>
                                            <span style="font-weight: bold">
                                                Is het vandaag zondag en is het PostNL-punt niet open?
                                            </span>
                                            <br />
                                            → Niet alle PostNL-punten zijn op zondag open. Wij begrijpen daarom ook dat
                                            je de gehuurde spullen maandag terugstuurt. Zorg dan dat je het complete
                                            pakket maandagmiddag voor 17:00 uur inlevert bij het PostNL-punt.
                                        </p>

                                        <p>
                                            <span style="font-weight: bold">
                                                Wil je morgen pas retourneren?
                                            </span>
                                            <br />
                                            → Neem dan even contact met ons op via 085-0600996 voor een extra huurdag
                                            (dit is 50% van de dagprijs).
                                        </p>

                                        <p>
                                            Heb je nog vragen? Dan kan je ons altijd direct bereiken op 085-0600996.
                                        </p>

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
