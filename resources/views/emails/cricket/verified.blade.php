@extends('emails.cricket.layout')

@section('title', $isOrder ? 'Order Confirmed' : 'Registration Confirmed')
@section('preheader', 'Your payment is verified and your VSHPL 2.0 ' . ($isOrder ? 'order' : 'registration') . ' is confirmed. Code ' . $r->customer_code)
@section('tag_a', $isOrder ? 'Order' : 'Registration')
@section('tag_b', 'Confirmed')

@php
    $label = 'padding:9px 0; font-size:13px; color:#6b7280; width:42%; vertical-align:top; border-bottom:1px solid #eef1f5;';
    $value = 'padding:9px 0; font-size:14px; color:#111827; font-weight:600; vertical-align:top; border-bottom:1px solid #eef1f5;';
@endphp

@section('content')
    {{-- Success hero --}}
    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0">
        <tr>
            <td align="center" style="padding:4px 0 18px;">
                <div style="width:64px; height:64px; line-height:64px; border-radius:50%; background:#1fd17a; color:#ffffff; font-size:34px; font-weight:800; margin:0 auto;">&#10003;</div>
                <div style="margin-top:14px; font-size:24px; font-weight:800; color:#0b1222;">{{ $isOrder ? 'Your order is confirmed!' : "You're in the squad!" }}</div>
                <div style="margin-top:6px; font-size:15px; color:#4b5563;">Your {{ $isOrder ? 'order' : 'registration' }} is successful and verified.</div>
            </td>
        </tr>
    </table>

    <p style="margin:0 0 18px; font-size:15px; line-height:1.6; color:#4b5563;">
        Hello <strong style="color:#0b1222;">{{ $r->full_name }}</strong>, we have received and verified your payment.
        @if ($isOrder)
            Your order of <strong>{{ $orderItems }}</strong> for the <strong>VSH Cricket Premier League 2.0</strong> is confirmed.
            Please show your reservation code when you collect your order from the organisers.
        @else
            Welcome to the <strong>VSH Cricket Premier League 2.0</strong>! We'll share team and match details with you soon.
        @endif
    </p>

    {{-- Confirmation card --}}
    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0"
        style="background:#ecfdf3; border:1px solid #a7f3c9; border-radius:12px;">
        <tr>
            <td style="padding:18px 20px;">
                <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0">
                    <tr>
                        <td style="font-size:11px; letter-spacing:2px; text-transform:uppercase; color:#047857;">Reservation code</td>
                        <td align="right" style="font-size:11px; letter-spacing:2px; text-transform:uppercase; color:#047857;">Amount paid</td>
                    </tr>
                    <tr>
                        <td style="font-size:26px; font-weight:800; letter-spacing:3px; color:#065f46; padding-top:4px;">{{ $r->customer_code }}</td>
                        <td align="right" style="font-size:24px; font-weight:800; color:#065f46; padding-top:4px;">₹{{ number_format($r->total_amount) }}</td>
                    </tr>
                </table>
                <div style="margin-top:12px;">
                    <span style="display:inline-block; padding:5px 12px; border-radius:999px; font-size:12px; font-weight:800; letter-spacing:1px; text-transform:uppercase; background:#1fd17a; color:#ffffff;">&#10003; Payment done</span>
                    <span style="display:inline-block; padding:5px 12px; border-radius:999px; font-size:12px; font-weight:800; letter-spacing:1px; text-transform:uppercase; background:#ffffff; color:#065f46; border:1px solid #a7f3c9;">{{ strtolower((string) $r->payment_method) === 'cash' ? 'Cash' : 'QR / UPI' }}</span>
                </div>
            </td>
        </tr>
    </table>

    {{-- Summary --}}
    <p style="margin:26px 0 10px; font-size:13px; font-weight:800; letter-spacing:1.5px; text-transform:uppercase; color:#ff5a1f;">{{ $isOrder ? 'Your order' : 'Your registration' }}</p>
    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0">
        <tr><td style="{{ $label }}">{{ method_exists($r, 'typeLabel') && !$r->is_player ? 'Full name' : "Player's full name" }}</td><td style="{{ $value }}">{{ $r->full_name }}</td></tr>
        <tr><td style="{{ $label }}">Flat / Wing</td><td style="{{ $value }}">{{ $r->house_number }}, Wing {{ $r->wing }}</td></tr>
        @if (method_exists($r, 'typeLabel'))
            <tr><td style="{{ $label }}">Registration type</td><td style="{{ $value }}">{{ $r->typeLabel() }}</td></tr>
        @endif
        @if (filled($r->player_roles))
            <tr><td style="{{ $label }}">Playing role</td><td style="{{ $value }}">{{ $r->player_roles }}</td></tr>
        @endif
        @if (filled($r->jersey_name))
            <tr><td style="{{ $label }}">Jersey</td><td style="{{ $value }}">{{ $r->jersey_name }} &nbsp;#{{ $r->jersey_number }} &nbsp;&middot;&nbsp; Size {{ $r->tshirt_size }}</td></tr>
        @endif
        @if (count($women) || count($kids))
            <tr><td style="{{ $label }}">Guests</td><td style="{{ $value }}">{{ count($women) }} women &middot; {{ count($kids) }} kids</td></tr>
        @endif
        @if (count($extraJerseys))
            <tr><td style="{{ $label }}">Additional jerseys</td><td style="{{ $value }}">{{ count($extraJerseys) }}</td></tr>
        @endif
        @if (!$isOrder || (int) $r->food_coupon_quantity > 0)
        <tr><td style="{{ $label }}">Food coupons</td><td style="{{ $value }}">{{ $foodCoupons }}<br><span style="color:#9ca3af; font-weight:400; font-size:12px;">{{ method_exists($r, 'typeLabel') && !$r->is_player ? 'Bought separately (no player registration)' : '1 included + additional bought' }}{{ count($women) + count($kids) ? ' + 1 per woman / kid' : '' }}</span></td></tr>
        @endif
    </table>
@endsection
