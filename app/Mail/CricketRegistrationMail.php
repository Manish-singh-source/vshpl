<?php

namespace App\Mail;

use App\Models\KidsRegistration;
use App\Models\Registration;
use App\Models\WomenRegistration;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

/**
 * VSHPL cricket registration emails.
 *
 *  - type "received": sent as soon as a player registers (cash or QR).
 *  - type "verified": sent when the admin changes payment from Pending to Done.
 */
class CricketRegistrationMail extends Mailable
{
    use Queueable, SerializesModels;

    public const RECEIVED = 'received';
    public const VERIFIED = 'verified';

    public function __construct(
        public Registration|WomenRegistration|KidsRegistration $registration,
        public string $type = self::RECEIVED,
    )
    {
    }

    public function envelope(): Envelope
    {
        $code = $this->registration->customer_code;
        // A jersey / food-only purchase is an "Order", not a player registration.
        $what = $this->isOrder() ? 'Order' : 'Registration';

        $subject = $this->type === self::VERIFIED
            ? "{$what} Confirmed - VSHPL 2.0 ({$code})"
            : ($this->isCash()
                ? "{$what} Received - Payment Pending ({$code})"
                : "{$what} Received - VSHPL 2.0 ({$code})");

        return new Envelope(
            from: new Address(config('mail.cricket_from.address'), config('mail.cricket_from.name')),
            subject: $subject,
        );
    }

    public function content(): Content
    {
        return new Content(
            view: $this->type === self::VERIFIED ? 'emails.cricket.verified' : 'emails.cricket.received',
            with: [
                'r' => $this->registration,
                'isCash' => $this->isCash(),
                'isOrder' => $this->isOrder(),
                'orderItems' => $this->orderItems(),
                'charges' => $this->charges(),
                'women' => $this->registration->women_details ?? [],
                'kids' => $this->registration->kids_details ?? [],
                'extraJerseys' => $this->registration->additional_jerseys ?? [],
                'foodCoupons' => $this->foodCoupons(),
                'contactEmail' => config('mail.cricket_from.address'),
                'logoPath' => public_path('assets/cricket/vsh-logo-cricket.png'),
            ],
        );
    }

    private function isCash(): bool
    {
        return strtolower((string) $this->registration->payment_method) === 'cash';
    }

    /** Women / Kids entry that only buys a jersey and/or food coupons (not playing). */
    private function isOrder(): bool
    {
        return !$this->registration instanceof Registration && !$this->registration->is_player;
    }

    /** What a non-player bought, e.g. "1 jersey and 2 food coupons". Empty for players. */
    private function orderItems(): string
    {
        if (!$this->isOrder()) {
            return '';
        }
        $r = $this->registration;
        $parts = [];
        if ($jerseys = $r->jerseyCount()) {
            $parts[] = $jerseys . ' ' . ($jerseys === 1 ? 'jersey' : 'jerseys');
        }
        if ($food = (int) $r->food_coupon_quantity) {
            $parts[] = $food . ' ' . ($food === 1 ? 'food coupon' : 'food coupons');
        }

        return implode(' and ', $parts);
    }

    /** Food coupons, e.g. "1 + 2 + 1 (guests) = 4 total". */
    private function foodCoupons(): string
    {
        return $this->registration->foodCoupons()['label'];
    }

    /** Line items of the payment summary: [label, amount]. */
    private function charges(): array
    {
        $r = $this->registration;

        // Women / Kids entry that only buys a jersey and/or food coupons (no player fee).
        if (!$r instanceof Registration && !$r->is_player) {
            $rows = [];
            if ($jerseys = $r->jerseyCount()) {
                $rows[] = [($jerseys === 1 ? 'Jersey' : 'Jerseys') . " ({$jerseys} × ₹250)", $jerseys * 250];
            }
            if ($food = (int) $r->food_coupon_quantity) {
                $rows[] = [($food === 1 ? 'Food coupon' : 'Food coupons') . " ({$food} × ₹250)", $food * 250];
            }

            return $rows;
        }

        $women = count($r->women_details ?? []);
        $kids = count($r->kids_details ?? []);
        $extraFood = max(0, (int) $r->food_coupon_quantity - 1);
        $extraJerseys = (int) $r->additional_jersey_quantity;

        $base = match (true) {
            $r instanceof WomenRegistration => 'Women registration',
            $r instanceof KidsRegistration => 'Kids registration',
            default => 'Player registration',
        };
        $rows = [["{$base} (incl. 1 jersey + 1 food coupon)", (int) ($r->registration_fee ?: 1000)]];
        if ($women) {
            $rows[] = ["Women participants ({$women} × ₹500)", $women * 500];
        }
        if ($kids) {
            $rows[] = ["Kids participants ({$kids} × ₹500)", $kids * 500];
        }
        if ($extraJerseys) {
            $rows[] = ["Additional jerseys ({$extraJerseys} × ₹250)", $extraJerseys * 250];
        }
        if ($extraFood) {
            $rows[] = ["Additional food coupons ({$extraFood} × ₹250)", $extraFood * 250];
        }

        return $rows;
    }
}
