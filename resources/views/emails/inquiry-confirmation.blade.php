<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Thank You</title>
</head>

<body style="margin:0;padding:0;background:#0a1212;font-family:'Segoe UI',Tahoma,Geneva,Verdana,sans-serif;">
    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background:#0a1212;">
        <tr>
            <td align="center" style="padding:40px 20px;">
                <table role="presentation" width="600" cellpadding="0" cellspacing="0"
                    style="background:#111e1e;border-radius:12px;overflow:hidden;border:1px solid #1e3030;box-shadow:0 8px 32px rgba(0,0,0,0.4);">
                    <tr>
                        <td style="padding:0;">
                            <table role="presentation" width="100%" cellpadding="0" cellspacing="0"
                                style="background:linear-gradient(135deg,#0d2626 0%,#1a4d4d 100%);">
                                <tr>
                                    <td style="padding:40px 40px 32px;text-align:center;">
                                        <div
                                            style="width:56px;height:56px;border-radius:50%;background:rgba(212,175,55,0.15);display:inline-block;text-align:center;line-height:56px;margin-bottom:16px;">
                                            <span style="font-size:26px;color:#d4af37;">&#x2714;</span>
                                        </div>
                                        <h1
                                            style="margin:0 0 4px;font-size:26px;font-weight:400;color:#eaf4f4;font-family:Georgia,serif;letter-spacing:-0.5px;">
                                            R2 <span style="color:#e5c971;font-style:italic;">Photography</span></h1>
                                        <p
                                            style="margin:0;font-size:11px;color:#99cccc;letter-spacing:3px;text-transform:uppercase;">
                                            Thank You for Your Enquiry</p>
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>
                    <tr>
                        <td style="padding:36px 40px 24px;">
                            <p style="margin:0 0 18px;font-size:15px;color:#b0cccc;line-height:1.8;">Dear <strong
                                    style="color:#eaf4f4;">{{ $inquiry->name }}</strong>,</p>
                            <p style="margin:0 0 8px;font-size:15px;color:#d0e6e6;line-height:1.8;">Thank you for
                                reaching out to <strong style="color:#e5c971;">R2 Photography</strong>! We have received
                                your enquiry and will get back to you within 24 hours.</p>
                        </td>
                    </tr>
                    <tr>
                        <td style="padding:0 40px;">
                            <table role="presentation" width="100%" cellpadding="0" cellspacing="0"
                                style="background:#0a1212;border-radius:8px;border:1px solid #1e3030;">
                                <tr>
                                    <td style="padding:22px 26px;">
                                        <p
                                            style="margin:0 0 14px;font-size:10px;color:#5a7a7a;text-transform:uppercase;letter-spacing:1.5px;">
                                            Your Enquiry Summary</p>
                                        <table role="presentation" width="100%" cellpadding="0" cellspacing="0">
                                            <tr>
                                                <td style="padding:4px 0;font-size:12px;color:#5a7a7a;width:100px;">Name
                                                </td>
                                                <td style="padding:4px 0;font-size:14px;color:#d0e6e6;">
                                                    {{ $inquiry->name }}</td>
                                            </tr>
                                            <tr>
                                                <td style="padding:4px 0;font-size:12px;color:#5a7a7a;">Phone</td>
                                                <td style="padding:4px 0;font-size:14px;color:#d0e6e6;">
                                                    {{ $inquiry->phone }}</td>
                                            </tr>
                                            <tr>
                                                <td style="padding:4px 0;font-size:12px;color:#5a7a7a;">Email</td>
                                                <td style="padding:4px 0;font-size:14px;color:#d0e6e6;">
                                                    {{ $inquiry->email }}</td>
                                            </tr>
                                            @if ($inquiry->service)
                                                <tr>
                                                    <td style="padding:4px 0;font-size:12px;color:#5a7a7a;">Service</td>
                                                    <td style="padding:4px 0;font-size:14px;color:#d0e6e6;">
                                                        {{ $inquiry->service }}</td>
                                                </tr>
                                            @endif
                                            @if ($inquiry->event_date)
                                                <tr>
                                                    <td style="padding:4px 0;font-size:12px;color:#5a7a7a;">Event Date
                                                    </td>
                                                    <td style="padding:4px 0;font-size:14px;color:#d0e6e6;">
                                                        {{ \Carbon\Carbon::parse($inquiry->event_date)->format('F j, Y') }}
                                                    </td>
                                                </tr>
                                            @endif
                                        </table>
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>
                    <tr>
                        <td style="padding:24px 40px 0;">
                            <table role="presentation" width="100%" cellpadding="0" cellspacing="0"
                                style="background:rgba(77,184,184,0.06);border-radius:8px;border:1px solid rgba(77,184,184,0.15);">
                                <tr>
                                    <td style="padding:16px 22px;">
                                        <p style="margin:0;font-size:13px;color:#99cccc;line-height:1.7;">Urgent ho to
                                            call ya WhatsApp karein: <strong style="color:#e5c971;font-size:15px;">+91
                                                98285 00839</strong></p>
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>
                    <tr>
                        <td style="padding:28px 40px 36px;">
                            <p style="margin:0;font-size:14px;color:#b0cccc;line-height:1.8;">We look forward to
                                capturing your special moments!</p>
                            <p style="margin:16px 0 0;font-size:14px;color:#b0cccc;line-height:1.8;">Warmly,<br>
                                <strong style="color:#eaf4f4;font-size:16px;">Ranjeet &amp; Creative Jasu</strong><br>
                                <span style="font-size:12px;color:#5a7a7a;">R2 Photography &middot; Sanchore,
                                    Rajasthan</span>
                            </p>
                        </td>
                    </tr>
                    <tr>
                        <td style="padding:0;">
                            <table role="presentation" width="100%" cellpadding="0" cellspacing="0"
                                style="background:#0d1a1a;">
                                <tr>
                                    <td style="padding:18px 40px;">
                                        <p style="margin:0;font-size:11px;color:#5a7a7a;text-align:center;">Follow us:
                                            <a href="https://instagram.com/r2_photography.in"
                                                style="color:#4db8b8;text-decoration:none;">Instagram</a> &middot; <a
                                                href="https://youtube.com/@r2photography07"
                                                style="color:#4db8b8;text-decoration:none;">YouTube</a>
                                        </p>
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
