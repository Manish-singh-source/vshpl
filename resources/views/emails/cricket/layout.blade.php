<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="x-apple-disable-message-reformatting">
    <title>@yield('title', 'VSH Cricket Premier League 2.0')</title>
</head>

<body style="margin:0; padding:0; background:#e9edf3; font-family:'Segoe UI', Arial, Helvetica, sans-serif; color:#1f2937;">
    {{-- Inbox preview text --}}
    <div style="display:none; max-height:0; overflow:hidden; opacity:0;">@yield('preheader')</div>

    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="background:#e9edf3;">
        <tr>
            <td align="center" style="padding:28px 12px;">
                <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0"
                    style="max-width:620px; background:#ffffff; border-radius:16px; overflow:hidden; box-shadow:0 6px 24px rgba(15,23,42,0.10);">

                    {{-- ===== Header ===== --}}
                    <tr>
                        <td align="center"
                            style="background:#07101d; background-image:linear-gradient(180deg,#132341 0%,#07101d 100%); padding:30px 24px 22px;">
                            @if (isset($message) && is_file($logoPath))
                                <img src="{{ $message->embed($logoPath) }}" width="92" alt="VSHPL"
                                    style="display:block; width:92px; height:auto; margin:0 auto 12px; border:0;">
                            @endif
                            <div style="font-size:24px; line-height:1.2; font-weight:800; letter-spacing:1px; color:#ffffff; text-transform:uppercase;">
                                VSH Cricket Premier League <span style="color:#ffcc00;">2.0</span>
                            </div>
                            <div style="margin-top:12px;">
                                <span style="display:inline-block; background:#ff5a1f; color:#ffffff; font-size:12px; font-weight:800; letter-spacing:2px; text-transform:uppercase; padding:6px 14px; border-radius:4px 0 0 4px;">@yield('tag_a')</span><span
                                    style="display:inline-block; background:#ffffff; color:#0b1222; font-size:12px; font-weight:800; letter-spacing:2px; text-transform:uppercase; padding:6px 14px; border-radius:0 4px 4px 0;">@yield('tag_b')</span>
                            </div>
                        </td>
                    </tr>
                    <tr>
                        <td style="height:5px; line-height:5px; font-size:0; background:#ffcc00; background-image:linear-gradient(90deg,#ff5a1f,#ff9a1f,#ffcc00);">&nbsp;</td>
                    </tr>

                    {{-- ===== Body ===== --}}
                    <tr>
                        <td style="padding:30px 30px 10px;">
                            @yield('content')
                        </td>
                    </tr>

                    {{-- ===== Tournament notes ===== --}}
                    <tr>
                        <td style="padding:6px 30px 26px;">
                            <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0"
                                style="background:#fff8e1; border:1px solid #ffe08a; border-left:4px solid #ffcc00; border-radius:10px;">
                                <tr>
                                    <td style="padding:14px 18px; font-size:13px; line-height:1.7; color:#5b4a12;">
                                        <strong style="text-transform:uppercase; letter-spacing:1px; font-size:12px; color:#8a6d00;">Please note</strong><br>
                                        @if ($isOrder ?? false)
                                            {{-- Jersey / food-coupon order (not playing) --}}
                                            &bull; The order amount is <strong>non-refundable</strong>.<br>
                                            &bull; Please show your <strong>reservation code</strong> when collecting your order.<br>
                                            &bull; Jerseys and food coupons will be <strong>handed out by the organisers</strong>.
                                        @else
                                            &bull; The registration fee is <strong>non-refundable</strong>.<br>
                                            &bull; You may be <strong>assigned to any team</strong> by the organisers.<br>
                                            &bull; You may be <strong>called for practice sessions</strong>.
                                        @endif
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>

                    {{-- ===== Footer ===== --}}
                    <tr>
                        <td align="center" style="background:#07101d; padding:22px 24px; color:#9aa6bf; font-size:12px; line-height:1.7;">
                            <div style="color:#ffffff; font-weight:700; font-size:13px; letter-spacing:1px;">VSHPL CRICKET TEAM</div>
                            Questions? Write to us at
                            <a href="mailto:{{ $contactEmail }}" style="color:#ffcc00; text-decoration:none;">{{ $contactEmail }}</a><br>
                            <span style="color:#6b7894;">This is an automated email about your VSHPL 2.0 registration.</span>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>

</html>
