<!DOCTYPE html>
<html lang="lv">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Jauna ziņa no FinSmart mājaslapas</title>
</head>
<body style="margin: 0; padding: 0; background-color: #edf3ef; font-family: Arial, Helvetica, sans-serif; color: #163229;">
    <table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="background: linear-gradient(180deg, #0d382d 0%, #123f32 100%); margin: 0; padding: 32px 16px;">
        <tr>
            <td align="center">
                <table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="max-width: 680px;">
                    <tr>
                        <td style="padding: 0 0 20px;">
                            <table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="border-radius: 24px 24px 0 0; overflow: hidden; background-color: #10392f;">
                                <tr>
                                    <td style="padding: 28px 32px; border-bottom: 3px solid #c9a45c;">
                                        <table role="presentation" width="100%" cellspacing="0" cellpadding="0">
                                            <tr>
                                                <td style="vertical-align: middle;">
                                                    <div style="font-size: 13px; letter-spacing: 0.18em; text-transform: uppercase; color: #c9a45c; margin-bottom: 8px;">SIA E&amp;I FinSmart</div>
                                                    <div style="font-size: 28px; line-height: 1.2; font-weight: 700; color: #ffffff;">Jauna ziņa no FinSmart mājaslapas</div>
                                                </td>
                                                <td align="right" style="vertical-align: middle;">
                                                    <div style="display: inline-block; border: 1px solid rgba(255,255,255,0.18); border-radius: 18px; padding: 10px 14px; color: #ffffff; font-size: 14px;">
                                                        FinSmart kontaktforma
                                                    </div>
                                                </td>
                                            </tr>
                                        </table>
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>

                    <tr>
                        <td style="background-color: #ffffff; border-radius: 0 0 24px 24px; padding: 32px; box-shadow: 0 20px 60px rgba(7, 31, 24, 0.18);">
                            <p style="margin: 0 0 24px; font-size: 16px; line-height: 1.7; color: #315447;">
                                Saņemta jauna ziņa no FinSmart mājaslapas kontaktformas. Zemāk atradīsiet iesniegto informāciju.
                            </p>

                            <table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="border-collapse: separate; border-spacing: 0; background-color: #f8fbf9; border: 1px solid #d6e6dd; border-radius: 20px; overflow: hidden;">
                                <tr>
                                    <td style="padding: 18px 24px; width: 190px; font-size: 13px; font-weight: 700; letter-spacing: 0.08em; text-transform: uppercase; color: #6d815f; border-bottom: 1px solid #d6e6dd;">Vārds</td>
                                    <td style="padding: 18px 24px; font-size: 16px; color: #163229; border-bottom: 1px solid #d6e6dd;">{{ $contactData['first_name'] }}</td>
                                </tr>
                                <tr>
                                    <td style="padding: 18px 24px; width: 190px; font-size: 13px; font-weight: 700; letter-spacing: 0.08em; text-transform: uppercase; color: #6d815f; border-bottom: 1px solid #d6e6dd;">Uzvārds</td>
                                    <td style="padding: 18px 24px; font-size: 16px; color: #163229; border-bottom: 1px solid #d6e6dd;">{{ $contactData['last_name'] }}</td>
                                </tr>
                                <tr>
                                    <td style="padding: 18px 24px; width: 190px; font-size: 13px; font-weight: 700; letter-spacing: 0.08em; text-transform: uppercase; color: #6d815f; border-bottom: 1px solid #d6e6dd;">E-pasts</td>
                                    <td style="padding: 18px 24px; font-size: 16px; color: #163229; border-bottom: 1px solid #d6e6dd;">
                                        <a href="mailto:{{ $contactData['email'] }}" style="color: #1f6e57; text-decoration: none;">{{ $contactData['email'] }}</a>
                                    </td>
                                </tr>
                                <tr>
                                    <td style="padding: 18px 24px; width: 190px; font-size: 13px; font-weight: 700; letter-spacing: 0.08em; text-transform: uppercase; color: #6d815f; vertical-align: top;">Komentārs vai ziņa</td>
                                    <td style="padding: 18px 24px; font-size: 16px; line-height: 1.75; color: #163229;">{!! nl2br(e($contactData['message'])) !!}</td>
                                </tr>
                            </table>

                            <div style="margin-top: 24px; padding: 18px 20px; border-left: 4px solid #c9a45c; background-color: #f4efe3; border-radius: 14px;">
                                <p style="margin: 0; font-size: 14px; line-height: 1.7; color: #5e5233;">
                                    Šī ziņa tika nosūtīta no FinSmart kontaktformas.
                                </p>
                            </div>

                            <table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="margin-top: 28px;">
                                <tr>
                                    <td style="font-size: 13px; line-height: 1.7; color: #5f766d;">
                                        SIA E&amp;I FinSmart<br>
                                        Grāmatvedības pakalpojumi ar skaidru, profesionālu saziņu.
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>
