<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>New Review</title>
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
                                                        <span style="font-size:22px;color:#d4af37;">&#x2605;</span>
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
                                            New Client Review</p>
                                        <h2
                                            style="margin:6px 0 0;font-size:22px;font-weight:400;color:#eaf4f4;font-family:Georgia,serif;">
                                            A client shared their experience</h2>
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
                                    <td colspan="2" style="padding-bottom:12px;">
                                        <p
                                            style="margin:0;font-size:10px;color:#5a7a7a;text-transform:uppercase;letter-spacing:1.5px;">
                                            Submitted</p>
                                        <p style="margin:4px 0 0;font-size:13px;color:#8aabab;">
                                            {{ optional($review->created_at)->format('F j, Y g:i A') ?? now()->format('F j, Y g:i A') }}
                                        </p>
                                    </td>
                                </tr>
                            </table>
                            <table role="presentation" width="100%" cellpadding="0" cellspacing="0"
                                style="margin:24px 0 28px;">
                                <tr>
                                    <td style="padding:0;vertical-align:top;width:50%;">
                                        <p
                                            style="margin:0;font-size:10px;color:#5a7a7a;text-transform:uppercase;letter-spacing:1.5px;">
                                            Reviewer</p>
                                        <p style="margin:4px 0 0;font-size:15px;color:#eaf4f4;font-weight:500;">
                                            {{ $review->reviewer_name }}</p>
                                        @if ($review->email)
                                            <p style="margin:4px 0 0;font-size:12px;color:#4db8b8;"><a
                                                    href="mailto:{{ $review->email }}"
                                                    style="color:#4db8b8;text-decoration:none;">{{ $review->email }}</a>
                                            </p>
                                        @endif
                                    </td>
                                    <td style="padding:0;vertical-align:top;width:50%;text-align:right;">
                                        <p
                                            style="margin:0;font-size:10px;color:#5a7a7a;text-transform:uppercase;letter-spacing:1.5px;">
                                            Rating</p>
                                        <p style="margin:4px 0 0;font-size:20px;color:#e5c971;letter-spacing:2px;">
                                            {{ str_repeat('★', $review->rating) }}{{ str_repeat('☆', 5 - $review->rating) }}
                                        </p>
                                        @if ($review->location)
                                            <p style="margin:4px 0 0;font-size:12px;color:#8aabab;">
                                                {{ $review->location }}</p>
                                        @endif
                                    </td>
                                </tr>
                                @if ($review->service)
                                    <tr>
                                        <td colspan="2" style="padding:12px 0 0;">
                                            <p
                                                style="margin:0;font-size:10px;color:#5a7a7a;text-transform:uppercase;letter-spacing:1.5px;">
                                                Service</p>
                                            <p style="margin:4px 0 0;font-size:14px;color:#d0e6e6;">
                                                {{ $review->service }}</p>
                                        </td>
                                    </tr>
                                @endif
                            </table>
                            <table role="presentation" width="100%" cellpadding="0" cellspacing="0"
                                style="margin:0 0 24px;background:#0a1212;border-radius:8px;">
                                <tr>
                                    <td style="padding:20px 24px;">
                                        <p
                                            style="margin:0 0 10px;font-size:10px;color:#5a7a7a;text-transform:uppercase;letter-spacing:1.5px;">
                                            Review</p>
                                        <p
                                            style="margin:0;font-size:14px;color:#d0e6e6;line-height:1.8;font-style:italic;">
                                            &ldquo;{{ $review->text }}&rdquo;</p>
                                    </td>
                                </tr>
                            </table>
                            @if (!$review->is_approved)
                                <table role="presentation" width="100%" cellpadding="0" cellspacing="0"
                                    style="margin:0 0 28px;background:rgba(212,175,55,0.05);border-radius:8px;border:1px solid rgba(212,175,55,0.15);">
                                    <tr>
                                        <td style="padding:14px 20px;">
                                            <table role="presentation" width="100%" cellpadding="0" cellspacing="0">
                                                <tr>
                                                    <td
                                                        style="font-size:16px;color:#e5c971;width:24px;vertical-align:top;">
                                                        &#x26A0;</td>
                                                    <td style="font-size:13px;color:#e5c971;line-height:1.5;">Pending
                                                        approval &mdash; website par appear nahi hoga jab tak approve na
                                                        kiya jaye.</td>
                                                </tr>
                                            </table>
                                        </td>
                                    </tr>
                                </table>
                            @endif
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
                                                    <p style="margin:0;font-size:12px;color:#5a7a7a;">Submitted via <a
                                                            href="https://r2photography.in"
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
