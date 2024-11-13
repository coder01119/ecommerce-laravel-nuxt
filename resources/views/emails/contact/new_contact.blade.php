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
                                        <h1>Nieuw contact formulier</h1>
                                        <p>Er is een nieuw contact formulier ingevuld op de website.</p>

                                        <table>
                                            <tr>
                                                <td>Voornaam:</td>
                                                <td>{{ $contact['first_name'] }}</td>
                                            </tr>
                                            <tr>
                                                <td>Achternaam:</td>
                                                <td>{{ $contact['last_name'] }}</td>
                                            </tr>
                                            <tr>
                                                <td>Email:</td>
                                                <td>{{ $contact['email'] }}</td>
                                            </tr>
                                            <tr>
                                                <td>Telefoon:</td>
                                                <td>{{ $contact['phone_number'] }}</td>
                                            </tr>
                                            <tr>
                                                <td>Bericht:</td>
                                                <td>{{ $contact['message'] }}</td>
                                            </tr>
                                        </table>

                                        <div role="separator" class="separator">‌</div>

                                        <p>Met vriendelijke groet,</p>
                                        <p>Team {{ config('app.name') }}</p>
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
