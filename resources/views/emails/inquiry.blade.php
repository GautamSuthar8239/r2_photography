<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>New Enquiry</title>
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
                                    <td style="padding:35px 40px 30px;">
                                        <table role="presentation" width="100%" cellpadding="0" cellspacing="0">
                                            <tr>
                                                <td style="vertical-align:middle;">
                                                    <div
                                                        style="width:48px;height:48px;border-radius:50%;background:rgba(212,175,55,0.15);display:inline-block;text-align:center;line-height:48px;vertical-align:middle;margin-right:12px;">
                                                        {{-- <span style="font-size:22px;color:#d4af37;">  --}}
                                                        <img src="https://r2photography.in/logo/og-image.png"
                                                            alt="R2 Photography Logo" width="48px" height="48px">
                                                        {{-- </span> --}}
                                                    </div>
                                                    <span
                                                        style="font-size:24px;font-weight:300;color:#eaf4f4;font-family:Georgia,serif;letter-spacing:-0.5px;vertical-align:middle;">R2
                                                        <span
                                                            style="color:#e5c971;font-style:italic;">Photography</span></span>
                                                </td>
                                                <td align="right" style="vertical-align:middle;">
                                                    <span
                                                        style="display:inline-block;width:50px;height:2px;background:linear-gradient(90deg,transparent,#d4af37);"></span>
                                                </td>
                                            </tr>
                                        </table>
                                        <p
                                            style="margin:20px 0 0;font-size:11px;color:#99cccc;letter-spacing:3px;text-transform:uppercase;">
                                            New Booking Enquiry
                                        </p>
                                        <h2
                                            style="margin:6px 0 0;font-size:22px;font-weight:400;color:#eaf4f4;font-family:Georgia,serif;">
                                            You've received a new enquiry from {{ $inquiry->name }}
                                        </h2>
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>
                    <tr>
                        <td style="padding:0 40px;">
                            <table role="presentation" width="100%" cellpadding="0" cellspacing="0"
                                style="margin-top:28px;">
                                <tr>
                                    <td colspan="2" style="padding-bottom:16px;">
                                        <p
                                            style="margin:0;font-size:10px;color:#5a7a7a;text-transform:uppercase;letter-spacing:1.5px;">
                                            Submitted</p>
                                        <p style="margin:4px 0 0;font-size:13px;color:#8aabab;">
                                            {{ optional($inquiry->created_at)->format('F j, Y g:i A') ?? now()->format('F j, Y g:i A') }}
                                        </p>
                                    </td>
                                </tr>
                            </table>
                            <table role="presentation" width="100%" cellpadding="0" cellspacing="0"
                                style="background:#0a1212;border-radius:8px;border:1px solid #1e3030;margin:16px 0 28px;">
                                <tr>
                                    <td style="padding:24px 28px;">
                                        <table role="presentation" width="100%" cellpadding="0" cellspacing="0">
                                            <p
                                                style="margin:0 0 16px;font-size:10px;color:#5a7a7a;text-transform:uppercase;letter-spacing:1.5px;">
                                                Client Details</p>
                                            <tr>
                                                <td style="padding:6px 0;font-size:12px;color:#5a7a7a;width:90px;">Name
                                                </td>
                                                <td style="padding:6px 0;font-size:14px;color:#d0e6e6;font-weight:500;">
                                                    {{ $inquiry->name }}</td>
                                            </tr>
                                            <tr>
                                                <td style="padding:6px 0;font-size:12px;color:#5a7a7a;width:90px;">Phone
                                                </td>
                                                <td style="padding:6px 0;font-size:14px;color:#d0e6e6;"><a
                                                        href="tel:{{ $inquiry->phone }}"
                                                        style="color:#4db8b8;text-decoration:none;">{{ $inquiry->phone }}</a>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td style="padding:6px 0;font-size:12px;color:#5a7a7a;width:90px;">Email
                                                </td>
                                                <td style="padding:6px 0;font-size:14px;color:#d0e6e6;"><a
                                                        href="mailto:{{ $inquiry->email }}"
                                                        style="color:#4db8b8;text-decoration:none;">{{ $inquiry->email }}</a>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td style="padding:6px 0;font-size:12px;color:#5a7a7a;width:90px;">
                                                    Service</td>
                                                <td style="padding:6px 0;font-size:14px;color:#d0e6e6;">
                                                    {{ $inquiry->service ?? 'Not specified' }}</td>
                                            </tr>
                                            @if ($inquiry->event_date)
                                                <tr>
                                                    <td style="padding:6px 0;font-size:12px;color:#5a7a7a;width:90px;">
                                                        Event Date</td>
                                                    <td style="padding:6px 0;font-size:14px;color:#d0e6e6;">
                                                        {{ \Carbon\Carbon::parse($inquiry->event_date)->format('F j, Y') }}
                                                    </td>
                                                </tr>
                                            @endif
                                        </table>
                                    </td>
                                </tr>
                            </table>
                            <table role="presentation" width="100%" cellpadding="0" cellspacing="0"
                                style="margin:0 0 28px;background:linear-gradient(135deg,rgba(212,175,55,0.06),rgba(77,184,184,0.04));border-radius:10px;border:1px solid rgba(212,175,55,0.12);">
                                <tr>
                                    <td style="padding:22px 26px;">
                                        <table role="presentation" width="100%" cellpadding="0" cellspacing="0">
                                            <tr>
                                                <td style="font-size:28px;color:#d4af37;width:30px;vertical-align:top;line-height:1;padding-right:12px;">&ldquo;</td>
                                                <td>
                                                    <p style="margin:0 0 14px;font-size:10px;color:#5a7a7a;text-transform:uppercase;letter-spacing:1.5px;">Client's Message</p>
                                                    <p style="margin:0;font-size:15px;color:#d0e6e6;line-height:1.8;white-space:pre-wrap;font-style:italic;">{{ $inquiry->message }}</p>
                                                </td>
                                                <td style="font-size:28px;color:#d4af37;width:30px;vertical-align:bottom;line-height:1;text-align:right;padding-left:12px;">&rdquo;</td>
                                            </tr>
                                        </table>
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>
                    <tr>
                        <td style="padding:0;">
                            <table role="presentation" width="100%" cellpadding="0" cellspacing="0"
                                style="background:#0d1a1a;">
                                <tr>
                                    <td style="padding:20px 40px;">
                                        <table role="presentation" width="100%" cellpadding="0" cellspacing="0">
                                            <tr>
                                                <td>
                                                    <p style="margin:0;font-size:12px;color:#5a7a7a;">This enquiry was
                                                        submitted via <a href="https://r2photography.in"
                                                            style="color:#4db8b8;text-decoration:none;">r2photography.in</a>
                                                    </p>
                                                </td>
                                                <td align="right">
                                                    <span style="font-size:10px;color:#3a6a6a;">&copy;
                                                        {{ date('Y') }} R2 Photography</span>
                                                </td>
                                            </tr>
                                        </table>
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
