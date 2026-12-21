@extends('emails.cricket.layout')

@section('title', $isOrder ? 'Order Received' : 'Registration Received')
@section('preheader')
    {{ $isCash ? 'Your payment of ₹' . number_format($r->total_amount) . ' is pending. Reservation code ' . $r->customer_code : ($isOrder ? 'We have received your order. Reservation code ' : 'We have received your registration. Reservation code ') . $r->customer_code }}
@endsection
@section('tag_a', $isOrder ? 'Order' : 'Registration')
@section('tag_b', 'Received')

@php
    $label = 'padding:9px 0; font-size:13px; color:#6b7280; width:42%; vertical-align:top; border-bottom:1px solid #eef1f5;';
    $value = 'padding:9px 0; font-size:14px; color:#111827; font-weight:600; vertical-align:top; border-bottom:1px solid #eef1f5;';
    $heading = 'margin:26px 0 10px; font-size:13px; font-weight:800; letter-spacing:1.5px; text-transform:uppercase; color:#ff5a1f;';
@endphp

@section('content')
    <p style="margin:0 0 6px; font-size:20px; font-weight:700; color:#0b1222;">Hello {{ $r->full_name }},</p>
    <p style="margin:0 0 20px; font-size:15px; line-height:1.6; color:#4b5563;">
        @if ($isOrder)
            Thank you for your order of <strong>{{ $orderItems }}</strong> for the
            <strong>VSH Cricket Premier League 2.0</strong>. Here are the details of your order.
        @else
            Thank you for registering for the <strong>VSH Cricket Premier League 2.0</strong>.
            Here are the details of your registration.
        @endif
    </p>

    {{-- Payment status banner --}}
    @if ($isCash)
        <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0"
            style="background:#fff1eb; border:1px solid #ffc6ad; border-radius:12px;">
            <tr>
                <td style="padding:16px 18px;">
                    <div style="font-size:16px; font-weight:800; color:#c2410c;">&#9888; Your payment is pending</div>
                    <div style="margin-top:6px; font-size:14px; line-height:1.6; color:#7c2d12;">
                        Please pay <strong>₹{{ number_format($r->total_amount) }}</strong> in cash to the organisers.
                        Your {{ $isOrder ? 'order' : 'registration' }} will be confirmed once the payment is received.
                    </div>
                </td>
            </tr>
        </table>
    @else
        <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0"
            style="background:#eef6ff; border:1px solid #bcd9ff; border-radius:12px;">
            <tr>
                <td style="padding:16px 18px;">
                    <div style="font-size:16px; font-weight:800; color:#1d4ed8;">&#128269; Payment under verification</div>
                    <div style="margin-top:6px; font-size:14px; line-height:1.6; color:#1e3a8a;">
                        We have received your QR payment screenshot. Our team will verify it and send you a
                        confirmation email once it is approved.
                    </div>
                </td>
            </tr>
        </table>
    @endif

    {{-- Reservation code --}}
    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="margin-top:18px;">
        <tr>
            <td align="center"
                style="background:#0b1426; border-radius:12px; padding:18px; border:2px dashed #ffcc00;">
                <div style="font-size:11px; letter-spacing:2px; text-transform:uppercase; color:#9aa6bf;">Reservation code</div>
                <div style="font-size:30px; font-weight:800; letter-spacing:4px; color:#ffcc00; margin-top:4px;">{{ $r->customer_code }}</div>
                <div style="font-size:12px; color:#9aa6bf; margin-top:4px;">Keep this code for all future communication</div>
            </td>
        </tr>
    </table>

    {{-- Player / buyer details --}}
    <p style="{{ $heading }}">{{ $isOrder ? 'Your details' : 'Player details' }}</p>
    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0">
        <tr><td style="{{ $label }}">{{ method_exists($r, 'typeLabel') && !$r->is_player ? 'Full name' : "Player's full name" }}</td><td style="{{ $value }}">{{ $r->full_name }}</td></tr>
        <tr><td style="{{ $label }}">Flat / Wing</td><td style="{{ $value }}">{{ $r->house_number }}, Wing {{ $r->wing }}</td></tr>
        <tr><td style="{{ $label }}">Mobile</td><td style="{{ $value }}">{{ $r->contact_number }}</td></tr>
        <tr><td style="{{ $label }}">Email</td><td style="{{ $value }}">{{ $r->email }}</td></tr>
        <tr><td style="{{ $label }}">Team category</td><td style="{{ $value }}">{{ $r->team_category }}</td></tr>
        @if (method_exists($r, 'typeLabel'))
            <tr><td style="{{ $label }}">Registration type</td><td style="{{ $value }}">{{ $r->typeLabel() }}</td></tr>
        @endif
        @if (filled($r->player_roles))
            <tr><td style="{{ $label }}">Playing role</td><td style="{{ $value }}">{{ $r->player_roles }}</td></tr>
        @endif
        @if (filled($r->jersey_name))
            <tr><td style="{{ $label }}">Jersey</td><td style="{{ $value }}">{{ $r->jersey_name }} &nbsp;#{{ $r->jersey_number }} &nbsp;&middot;&nbsp; Size {{ $r->tshirt_size }}</td></tr>
        @endif
        @if ($r->is_owner)
            <tr><td style="{{ $label }}">Team owner</td><td style="{{ $value }}">Yes</td></tr>
        @endif
        @if ($r->is_sponsor)
            <tr><td style="{{ $label }}">Sponsor</td><td style="{{ $value }}">Yes</td></tr>
        @endif
        @if (!$isOrder || (int) $r->food_coupon_quantity > 0)
        <tr><td style="{{ $label }}">Food coupons</td><td style="{{ $value }}">{{ $foodCoupons }}<br><span style="color:#9ca3af; font-weight:400; font-size:12px;">{{ method_exists($r, 'typeLabel') && !$r->is_player ? 'Bought separately (no player registration)' : '1 included + additional bought' }}{{ count($women) + count($kids) ? ' + 1 per woman / kid' : '' }}</span></td></tr>
        @endif
    </table>

    {{-- Guests & extra jerseys --}}
    @if (count($women) || count($kids) || count($extraJerseys))
        <p style="{{ $heading }}">{{ $isOrder ? 'Additional jerseys' : 'Guests & jerseys' }}</p>
        <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0"
            style="border:1px solid #e5e7eb; border-radius:10px; overflow:hidden;">
            <tr style="background:#f3f5f9;">
                <td style="padding:9px 12px; font-size:11px; font-weight:800; letter-spacing:1px; text-transform:uppercase; color:#6b7280;">Who</td>
                <td style="padding:9px 12px; font-size:11px; font-weight:800; letter-spacing:1px; text-transform:uppercase; color:#6b7280;">Jersey</td>
            </tr>
            @foreach ($women as $w)
                <tr>
                    <td style="padding:9px 12px; font-size:14px; border-top:1px solid #eef1f5;">{{ $w['name'] }} <span style="color:#9ca3af; font-size:12px;">(Woman)</span></td>
                    <td style="padding:9px 12px; font-size:14px; border-top:1px solid #eef1f5;">{{ $w['jersey_name'] }} #{{ $w['jersey_number'] }} &middot; {{ $w['jersey_size'] }}</td>
                </tr>
            @endforeach
            @foreach ($kids as $k)
                <tr>
                    <td style="padding:9px 12px; font-size:14px; border-top:1px solid #eef1f5;">{{ $k['name'] }} <span style="color:#9ca3af; font-size:12px;">(Kid, {{ $k['age'] }} yrs)</span></td>
                    <td style="padding:9px 12px; font-size:14px; border-top:1px solid #eef1f5;">{{ $k['jersey_name'] }} #{{ $k['jersey_number'] }} &middot; {{ $k['jersey_size'] }}</td>
                </tr>
            @endforeach
            @foreach ($extraJerseys as $j)
                <tr>
                    <td style="padding:9px 12px; font-size:14px; border-top:1px solid #eef1f5;">Additional jersey</td>
                    <td style="padding:9px 12px; font-size:14px; border-top:1px solid #eef1f5;">{{ $j['jersey_name'] }} #{{ $j['jersey_number'] }} &middot; {{ $j['jersey_size'] }}</td>
                </tr>
            @endforeach
        </table>
    @endif

    {{-- Payment summary --}}
    <p style="{{ $heading }}">Payment summary</p>
    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0"
        style="border:1px solid #e5e7eb; border-radius:10px; overflow:hidden;">
        @foreach ($charges as [$item, $amount])
            <tr>
                <td style="padding:10px 14px; font-size:14px; color:#374151; border-bottom:1px solid #eef1f5;">{{ $item }}</td>
                <td align="right" style="padding:10px 14px; font-size:14px; color:#111827; font-weight:600; border-bottom:1px solid #eef1f5; white-space:nowrap;">₹{{ number_format($amount) }}</td>
            </tr>
        @endforeach
        <tr style="background:#0b1426;">
            <td style="padding:13px 14px; font-size:15px; font-weight:800; color:#ffffff;">Total</td>
            <td align="right" style="padding:13px 14px; font-size:18px; font-weight:800; color:#ffcc00; white-space:nowrap;">₹{{ number_format($r->total_amount) }}</td>
        </tr>
    </table>

    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="margin-top:12px;">
        <tr>
            <td style="font-size:14px; color:#4b5563;">
                Payment method: <strong style="color:#111827;">{{ $isCash ? 'Cash' : 'QR / UPI' }}</strong>
            </td>
            <td align="right">
                <span style="display:inline-block; padding:5px 12px; border-radius:999px; font-size:12px; font-weight:800; letter-spacing:1px; text-transform:uppercase; background:#fff1eb; color:#c2410c; border:1px solid #ffc6ad;">
                    {{ $isCash ? 'Payment pending' : 'Verification pending' }}
                </span>
            </td>
        </tr>
    </table>
@endsection
