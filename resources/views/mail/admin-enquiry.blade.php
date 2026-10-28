<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $heading }} | GAGE</title>
    <style>
        body { margin: 0; padding: 0; }
        table { border-collapse: collapse; }
        a { color: #111111; }
        @media only screen and (max-width: 600px) {
            .email-shell { padding: 16px 10px !important; }
            .email-body { padding: 24px 20px !important; }
            .email-heading { font-size: 22px !important; }
            .detail-label { width: 80px !important; }
        }
    </style>
</head>
<body style="margin:0;padding:0;background:#f3f4f6;font-family:Arial,Helvetica,sans-serif;color:#111111;">
    <table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="background:#f3f4f6;">
        <tr>
            <td align="center" class="email-shell" style="padding:32px 16px;">
                <table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="max-width:600px;">
                    <tr>
                        <td style="background:#ffffff;border-top:4px solid #111111;">
                            <table role="presentation" width="100%" cellspacing="0" cellpadding="0">
                                <tr>
                                    <td align="center" style="padding:36px 24px 24px;">
                                        <a href="{{ route('frontend.home') }}" style="text-decoration:none;">
                                            <img src="{{ $message->embed(public_path('assets/logo.png')) }}" width="216" height="50" alt="GAGE — Experts in Safety &amp; Security" style="display:block;width:216px;max-width:100%;height:auto;border:0;">
                                        </a>
                                    </td>
                                </tr>
                                <tr>
                                    <td class="email-body" style="padding:12px 36px 36px;">
                                        <h1 class="email-heading" style="margin:0 0 20px;text-align:center;font-size:25px;line-height:1.35;font-weight:700;">{{ $heading }}</h1>
                                        <p style="margin:0 0 10px;text-align:center;font-size:14px;line-height:1.7;">Hello {{ $adminName }},</p>
                                        <p style="margin:0 0 28px;text-align:center;font-size:14px;line-height:1.7;color:#5f6670;">A new enquiry has been received through the GAGE website. Please review the details below.</p>

                                        <table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="background:#f7f8fa;border-radius:6px;">
                                            <tr><td style="padding:18px 16px;">
                                                <table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="font-size:13px;line-height:1.6;">
                                                    @foreach (['Name' => $enquiry->full_name, 'Enquiry' => $summary, 'Email' => $email, 'Phone' => $phone] as $label => $value)
                                                        <tr>
                                                            <td class="detail-label" style="padding:7px 12px 7px 0;vertical-align:top;width:100px;color:#6b7280;">{{ $label }}</td>
                                                            <td style="padding:7px 0;vertical-align:top;word-break:break-word;overflow-wrap:anywhere;color:#111111;">{{ $value }}</td>
                                                        </tr>
                                                    @endforeach
                                                </table>
                                            </td></tr>
                                        </table>

                                        <table role="presentation" cellspacing="0" cellpadding="0" align="center" style="margin:28px auto 0;">
                                            <tr><td align="center" bgcolor="#111111" style="border-radius:5px;">
                                                <a href="{{ $enquiryUrl }}" style="display:inline-block;padding:15px 26px;border:1px solid #111111;border-radius:5px;font-size:14px;font-weight:700;color:#ffffff;text-decoration:none;">View enquiry in CMS</a>
                                            </td></tr>
                                        </table>
                                        <p style="margin:16px 0 32px;text-align:center;font-size:12px;line-height:1.6;color:#6b7280;">Sign in to the CMS to review the full details and follow up.</p>
                                        <p style="margin:0 0 6px;font-size:14px;line-height:1.6;">Best regards,</p>
                                        <p style="margin:0;font-size:14px;line-height:1.6;font-weight:700;">GAGE Website Team</p>
                                    </td>
                                </tr>
                                <tr>
                                    <td align="center" style="padding:20px 24px;border-top:1px solid #e5e7eb;font-size:12px;line-height:1.8;">
                                        <a href="{{ route('frontend.home') }}" style="color:#111111;text-decoration:underline;">Visit our website</a>
                                        <span style="padding:0 10px;color:#c0c4ca;">|</span>
                                        <a href="mailto:info@gage.com.mv" style="color:#111111;text-decoration:underline;">info@gage.com.mv</a>
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>
                    <tr>
                        <td align="center" style="padding:24px 20px;font-size:11px;line-height:1.8;color:#747b85;">
                            <p style="margin:0 0 6px;font-weight:700;color:#4b5563;">GAGE · Experts in Safety &amp; Security</p>
                            <p style="margin:0;">H. Noomuraka, 1st Floor, Hadheebee Magu<br>Malé 20086, Republic of Maldives</p>
                            <p style="margin:12px 0 0;">This is an automated notification from the GAGE website.</p>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>
