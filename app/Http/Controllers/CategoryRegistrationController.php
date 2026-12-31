<?php

namespace App\Http\Controllers;

use App\Mail\CricketRegistrationMail;
use App\Models\KidsRegistration;
use App\Models\WomenRegistration;
use App\Support\RegistrationLimit;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\{DB, Log, Mail, Validator};
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

/**
 * VSHPL Women (/vshw) and Kids (/vshk) registrations and their admin pages.
 * Each category has its own table: women_registrations / kids_registrations.
 */
class CategoryRegistrationController extends Controller
{
    /** Registration fee: includes 1 jersey + 1 food coupon. */
    public const FEE = 600;

    /** Each additional jersey / additional food coupon. */
    public const EXTRA_ITEM_PRICE = 250;

    private const MODELS = [
        'women' => WomenRegistration::class,
        'kids' => KidsRegistration::class,
    ];

    // ------------------------------------------------------------------
    // Public forms
    // ------------------------------------------------------------------

    public function womenForm()
    {
        return view('women-registration', ['fee' => self::FEE]);
    }

    public function kidsForm()
    {
        return view('kids-registration', ['fee' => self::FEE]);
    }

    public function storeWomen(Request $request)
    {
        return $this->store($request, 'women');
    }

    public function storeKids(Request $request)
    {
        return $this->store($request, 'kids');
    }

    private function store(Request $request, string $category)
    {
        $isKids = $category === 'kids';
        $model = self::MODELS[$category];
        $table = (new $model)->getTable();

        // What is being bought: playing (includes 1 jersey + 1 food coupon), or only a jersey and/or food.
        $isPlayer = $request->boolean('is_player', true);
        $hasJersey = $isPlayer || $request->boolean('wants_jersey');
        $hasFood = $isPlayer || $request->boolean('wants_food');

        // Per-form player limit (Women 27, Kids 27). Checked before validation so late
        // submissions always get the clear "full" message. Jersey / food-only orders use no place.
        if ($isPlayer && RegistrationLimit::isFull($category)) {
            return response()->json(['success' => false, 'message' => RegistrationLimit::message($category)], 422);
        }
        if (!$hasJersey && !$hasFood) {
            return response()->json(['success' => false, 'message' => 'Please select at least one option: Player, Food Coupon or Jersey.'], 422);
        }

        $rules = $this->entryRules($isKids, $isPlayer, $hasJersey, $hasFood, $this->emailRule($isKids, $table)) + [
            'profile_image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg,webp|max:2048',
            'agreement' => 'required|in:1',
            'payment_screenshot' => 'required_if:payment_method,qr|nullable|image|mimes:jpeg,png,jpg,webp|max:5120',
            'additional_jersey_quantity' => 'nullable|integer|min:0|max:20',
        ];

        $validator = Validator::make($request->all(), $rules, [
            'email.unique' => 'This email has already been used for a women registration.',
            'agreement.in' => $isKids
                ? 'Please confirm the parent / guardian consent.'
                : 'Please accept the society and tournament rules.',
            'payment_screenshot.required_if' => 'Please upload the screenshot of your QR payment.',
            'payment_screenshot.image' => 'Payment proof must be an image (JPG, PNG or WEBP).',
            'payment_screenshot.max' => 'Payment proof must not be larger than 5 MB.',
            'jersey_number.regex' => 'Jersey number must be 1 to 3 digits.',
            'jersey_name.regex' => 'Jersey name can only contain letters, spaces, dots, hyphens and apostrophes.',
            'age.min' => 'Kids must be between 7 and 15 years old.',
            'age.max' => 'Kids must be between 7 and 15 years old.',
            'gender.required' => 'Please select boy or girl.',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $validator->errors(),
            ], 422);
        }

        $additionalJerseys = $hasJersey ? $this->upperJerseys($request->input('additional_jerseys', [])) : [];

        if ($hasJersey && count($additionalJerseys) !== (int) $request->additional_jersey_quantity) {
            return response()->json(['success' => false, 'message' => 'Please complete all additional jersey details.'], 422);
        }

        $food = $hasFood ? (int) $request->food_coupon_quantity : 0;
        $totalAmount = $model::priceFor($isPlayer, $hasJersey, $food, count($additionalJerseys));

        DB::beginTransaction();
        try {
            // Re-check inside the transaction so two simultaneous submissions cannot both take the last place.
            if ($isPlayer && RegistrationLimit::isFull($category, lock: true)) {
                DB::rollBack();

                return response()->json(['success' => false, 'message' => RegistrationLimit::message($category)], 422);
            }

            $data = [
                'customer_code' => $this->nextCustomerCode($model),
                'profile_image' => $this->storeUpload($request, 'profile_image', 'uploads/profile_images'),
                'full_name' => $request->full_name,
                'is_player' => $isPlayer,
                'house_number' => $request->house_number,
                'wing' => $request->wing,
                'contact_number' => $request->contact_number,
                'email' => $request->email,
                'player_roles' => $isPlayer ? $request->player_roles : null,
                'tshirt_size' => $hasJersey ? $request->tshirt_size : null,
                'jersey_number' => $hasJersey ? $request->jersey_number : null,
                'jersey_name' => $hasJersey ? strtoupper(trim($request->jersey_name)) : null,
                'agreement' => true,
                'additional_jerseys' => $additionalJerseys,
                'additional_jersey_quantity' => count($additionalJerseys),
                'food_coupon_quantity' => $food,
                'registration_fee' => $isPlayer ? self::FEE : 0,
                'total_amount' => $totalAmount,
                'payment_method' => $request->payment_method,
                'payment_screenshot' => $request->payment_method === 'qr'
                    ? $this->storeUpload($request, 'payment_screenshot', 'uploads/payment_screenshots')
                    : null,
                'payment' => 'Pending',
            ];
            $data += $isKids
                ? ['age' => (int) $request->age, 'gender' => $request->gender, 'guardian_name' => $request->guardian_name]
                : ['is_owner' => false, 'is_sponsor' => false];

            $registration = $model::create($data);

            DB::commit();

            $this->sendMail($registration, CricketRegistrationMail::RECEIVED);

            return response()->json([
                'success' => true,
                'message' => 'Thank you for registering!',
                'customer_code' => $registration->customer_code,
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error(ucfirst($category) . ' Registration Error: ' . $e->getMessage());

            return response()->json([
                'success' => false,
                'message' => 'Something went wrong while saving your registration. Please try again.',
            ], 500);
        }
    }

    // ------------------------------------------------------------------
    // Admin
    // ------------------------------------------------------------------

    public function admin(string $category)
    {
        $model = self::MODELS[$category];

        return view('category-admin', [
            'category' => $category,
            'label' => $model::CATEGORY,
            'registrations' => $model::latest()->get(),
        ]);
    }

    /** Admin "Edit" popup: same rules as the public form; the total is recalculated. */
    public function update(Request $request, string $category, int $id)
    {
        $isKids = $category === 'kids';
        $model = self::MODELS[$category];
        $registration = $model::findOrFail($id);

        $isPlayer = $request->boolean('is_player', true);
        $hasJersey = $isPlayer || $request->boolean('wants_jersey');
        $hasFood = $isPlayer || $request->boolean('wants_food');
        if (!$hasJersey && !$hasFood) {
            return response()->json(['success' => false, 'message' => 'Choose a type: Player, Jersey and/or Food.'], 422);
        }

        $rules = $this->entryRules($isKids, $isPlayer, $hasJersey, $hasFood,
            $this->emailRule($isKids, $registration->getTable(), $registration->id))
            + ['additional_jerseys' => $hasJersey ? 'present|array|max:20' : 'nullable|array|max:0'];

        $validator = Validator::make($request->all(), $rules, [
            'contact_number.regex' => 'Contact number must be exactly 10 digits.',
            'email.unique' => 'Another women registration already uses this email.',
            'jersey_number.regex' => 'Jersey number must be 1 to 3 digits.',
            'jersey_name.regex' => 'Jersey name can only contain letters, spaces, dots, hyphens and apostrophes.',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $validator->errors(),
            ], 422);
        }

        $data = $validator->validated();
        $data['is_player'] = $isPlayer;
        $data['player_roles'] = $isPlayer ? $data['player_roles'] : null;
        foreach (['tshirt_size', 'jersey_number', 'jersey_name'] as $field) {
            $data[$field] = $hasJersey ? $data[$field] : null;
        }
        if ($hasJersey) {
            $data['jersey_name'] = strtoupper(trim($data['jersey_name']));
        }
        $data['additional_jerseys'] = $hasJersey ? $this->upperJerseys($data['additional_jerseys'] ?? []) : [];
        $data['additional_jersey_quantity'] = count($data['additional_jerseys']);
        $data['food_coupon_quantity'] = $hasFood ? (int) $data['food_coupon_quantity'] : 0;
        // Players keep the fee they signed up with; non-players pay per item only.
        $data['registration_fee'] = $isPlayer ? ((int) $registration->registration_fee ?: self::FEE) : 0;
        $data['total_amount'] = $data['registration_fee']
            + $model::priceFor($isPlayer, $hasJersey, $data['food_coupon_quantity'], $data['additional_jersey_quantity'])
            - ($isPlayer ? self::FEE : 0);

        $registration->update($data);

        return response()->json(['success' => true, 'message' => 'Registration details updated successfully!']);
    }

    public function updatePayment(Request $request, string $category, int $id)
    {
        $request->validate(['payment' => 'required|in:Pending,Done']);

        $registration = self::MODELS[$category]::findOrFail($id);
        $previous = $registration->payment;
        $registration->update(['payment' => $request->payment]);

        // Final confirmation email once the payment is verified, as for men's registrations.
        if ($request->payment === 'Done' && $previous !== 'Done') {
            $this->sendMail($registration, CricketRegistrationMail::VERIFIED);
        }

        return response()->json(['success' => true, 'message' => 'Payment status updated.']);
    }

    public function destroy(string $category, int $id)
    {
        self::MODELS[$category]::findOrFail($id)->delete();

        return response()->json(['success' => true, 'message' => 'Registration deleted.']);
    }

    public function export(string $category)
    {
        $model = self::MODELS[$category];
        $isKids = $category === 'kids';
        $registrations = $model::oldest()->get();

        $columns = array_merge(
            ['Reservation Code', 'Type', 'Full Name'],
            $isKids ? ['Age', 'Gender', 'Parent / Guardian'] : [],
            ['Flat No', 'Wing', 'Contact No', 'Email', 'Player Role', 'Jersey Size', 'Jersey Number', 'Jersey Name'],
            ['Additional Jerseys', 'Total Jerseys', 'Food Coupons', 'Total Amount', 'Payment Method', 'Payment Status', 'Payment Proof', 'Registered On'],
        );

        $callback = function () use ($registrations, $columns, $isKids) {
            $file = fopen('php://output', 'w');
            fputcsv($file, $columns);

            foreach ($registrations as $r) {
                $extra = collect($r->additional_jerseys ?? [])
                    ->map(fn ($j) => "{$j['jersey_name']} #{$j['jersey_number']} ({$j['jersey_size']})")
                    ->implode('; ');

                fputcsv($file, array_merge(
                    [$r->customer_code, $r->typeLabel(), $r->full_name],
                    $isKids ? [$r->age, $r->gender, $r->guardian_name] : [],
                    [$r->house_number, $r->wing, $r->contact_number, $r->email, $r->player_roles, $r->tshirt_size, $r->jersey_number, $r->jersey_name],
                    [$extra, $r->jerseyCount(), $r->foodCoupons()['total'], $r->total_amount, $r->payment_method, $r->payment,
                        $r->payment_screenshot ? asset($r->payment_screenshot) : '', $r->created_at?->copy()->timezone('Asia/Kolkata')->format('d M Y') ?? ''], // date in India time
                ));
            }

            fclose($file);
        };

        return response()->stream($callback, 200, [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => "attachment; filename={$category}-registrations.csv",
            'Pragma' => 'no-cache',
            'Cache-Control' => 'must-revalidate, post-check=0, pre-check=0',
            'Expires' => '0',
        ]);
    }

    // ------------------------------------------------------------------
    // Helpers
    // ------------------------------------------------------------------

    /**
     * Fields shared by the public form and the admin edit. Role is asked only of players,
     * jersey details only when a jersey is included, food quantity only when food is included.
     */
    private function entryRules(bool $isKids, bool $isPlayer, bool $hasJersey, bool $hasFood, array $email): array
    {
        $jerseyName = ['required', 'string', 'max:15', 'regex:/^[A-Za-z][A-Za-z .\'-]*$/'];
        $jerseyNumber = ['required', 'regex:/^[0-9]{1,3}$/'];
        // Kids jerseys come in XS to XL; women also have XXL.
        $size = $isKids ? 'required|in:XS,S,M,L,XL' : 'required|in:XS,S,M,L,XL,XXL';

        $rules = [
            'is_player' => 'nullable|in:0,1',
            'wants_jersey' => 'nullable|in:0,1',
            'wants_food' => 'nullable|in:0,1',
            'full_name' => 'required|string|max:255',
            'house_number' => 'required|string|max:255',
            'wing' => 'required|in:A,B,C,D,E',
            'contact_number' => 'required|regex:/^[0-9]{10}$/',
            'email' => $email,
            'payment_method' => 'required|in:qr,cash',
            'player_roles' => $isPlayer ? 'required|in:Batsman,Bowler,All-rounder,Wicket-keeper' : 'nullable',
            'tshirt_size' => $hasJersey ? $size : 'nullable',
            'jersey_number' => $hasJersey ? $jerseyNumber : 'nullable',
            'jersey_name' => $hasJersey ? $jerseyName : 'nullable',
            'food_coupon_quantity' => $hasFood ? 'required|integer|min:1|max:10' : 'nullable',
        ];
        if ($hasJersey) {
            $rules += [
                'additional_jerseys' => 'nullable|array|max:20',
                'additional_jerseys.*.jersey_size' => $size,
                'additional_jerseys.*.jersey_name' => $jerseyName,
                'additional_jerseys.*.jersey_number' => $jerseyNumber,
            ];
        }

        return $rules + ($isKids
            ? [
                'age' => 'required|integer|min:7|max:15',
                'gender' => 'required|in:Boy,Girl',
                'guardian_name' => 'required|string|max:255',
            ]
            : []);
    }

    /** A parent may register several kids with one email, so only Women emails must be unique. */
    private function emailRule(bool $isKids, string $table, ?int $ignoreId = null): array
    {
        $email = ['required', 'email', 'max:255'];
        if (!$isKids) {
            $email[] = Rule::unique($table, 'email')->ignore($ignoreId);
        }

        return $email;
    }

    private function upperJerseys(array $jerseys): array
    {
        return array_values(array_map(function (array $jersey) {
            $jersey['jersey_name'] = strtoupper(trim($jersey['jersey_name'] ?? ''));
            return $jersey;
        }, $jerseys));
    }

    /** Next reservation code, e.g. VSW0001 / VSK0001 (locked so simultaneous sign-ups never clash). */
    private function nextCustomerCode(string $model): string
    {
        $highest = $model::lockForUpdate()
            ->pluck('customer_code')
            ->map(fn ($code) => (int) preg_replace('/\D/', '', $code))
            ->max() ?? 0;

        return $model::CODE_PREFIX . str_pad((string) ($highest + 1), 4, '0', STR_PAD_LEFT);
    }

    private function storeUpload(Request $request, string $field, string $folder): ?string
    {
        if (!$request->hasFile($field) || !$request->file($field)->isValid()) {
            return null;
        }

        $file = $request->file($field);
        $filename = time() . '_' . Str::random(8) . '.' . $file->getClientOriginalExtension();
        $file->move(public_path($folder), $filename);

        return $folder . '/' . $filename;
    }

    /** Failures are logged, never thrown, so a mail problem never loses a registration. */
    private function sendMail(Model $registration, string $type): void
    {
        if (!$registration->email) {
            return;
        }

        try {
            Mail::mailer('cricket')->to($registration->email)->send(new CricketRegistrationMail($registration, $type));
        } catch (\Throwable $e) {
            Log::error("Cricket {$type} email failed for {$registration->customer_code}: " . $e->getMessage());
        }
    }
}
