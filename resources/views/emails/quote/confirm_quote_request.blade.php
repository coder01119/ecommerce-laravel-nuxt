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

                                        <p>Beste {{ $quote->first_name }},
                                            <br />
                                            Nogmaals bedankt voor je offerte aanvraag.
                                            <br />
                                            Heb de offerte goed ontvangen?
                                            <br />
                                            Als er nog vragen zijn kan je altijd even bellen op: 085-0600996.
                                        </p>

                                        <p>
                                            Met vriendelijke groet,<br />
                                            Daniek de Groot
                                        </p>

                                        <img src="/images/daniek-sign.jpg" alt="Daniek de Groot" height="70" />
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
