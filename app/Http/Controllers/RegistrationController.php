<?php

namespace App\Http\Controllers;

use Laravolt\Avatar\Avatar;
use App\Mail\CricketRegistrationMail;
use App\Models\Registration;
use App\Models\Team;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\{DB, Log, Mail, Validator};
use Illuminate\Support\Str;

class RegistrationController extends Controller
{
    private const MAX_REGISTRATIONS = 60;

    public function store(Request $request)
    {
        $registrationLimitMessage = 'The 60 registration entries have been completed. We are currently unable to accept any more entries.';

        // Form deactivated: also stops pages that were left open and direct posts
        if (!config('vshpl.registration_open')) {
            return response()->json([
                'success' => false,
                'message' => 'Registrations are closed. We are currently unable to accept any more entries.',
            ], 422);
        }

        // Check before validation so submissions after the limit always receive
        // the clear capacity message, even if the submitted form is incomplete.
        if (Registration::count() >= self::MAX_REGISTRATIONS) {
            return response()->json([
                'success' => false,
                'message' => $registrationLimitMessage,
            ], 422);
        }

        // Validate input
        $validator = Validator::make($request->all(), [
            'profile_image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'full_name' => 'required|string|max:255',
            'house_number' => 'required|string|max:255',
            'wing' => 'required|string|max:255',
            'contact_number' => 'required|regex:/^[0-9]{10}$/',
            'email' => 'required|email|max:255|unique:registrations,email',
            'team_category' => 'required|in:Men',
            'player_roles' => 'required|string|min:1',
            'tshirt_size' => 'required|string|in:XS,S,M,L,XL,XXL',
            'jersey_number' => ['required', 'regex:/^[0-9]{1,3}$/'],
            'jersey_name' => ['required', 'string', 'max:15', 'regex:/^[A-Za-z][A-Za-z .\'-]*$/'],
            'agreement' => 'required|in:0,1',
            'sponsor' => 'required|in:0,1',
            'is_owner' => 'nullable|in:0,1',
            'payment_screenshot' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:5120',
            'payment_method' => 'required|in:qr,cash',
            'food_coupon_quantity' => 'required|integer|min:1|max:10',
            'additional_jersey_quantity' => 'required|integer|min:0|max:20',
            'women_details' => 'nullable|array',
            'kids_details' => 'nullable|array',
            'additional_jerseys' => 'nullable|array',
            'women_details.*.name' => 'required|string|max:255',
            'women_details.*.jersey_size' => 'required|in:XS,S,M,L,XL,XXL',
            'women_details.*.jersey_name' => ['required', 'string', 'max:15', 'regex:/^[A-Za-z][A-Za-z .\'-]*$/'],
            'women_details.*.jersey_number' => ['required', 'regex:/^[0-9]{1,3}$/'],
            'kids_details.*.name' => 'required|string|max:255',
            'kids_details.*.age' => 'required|integer|min:1|max:18',
            'kids_details.*.jersey_size' => 'required|in:XS,S,M,L,XL,XXL',
            'kids_details.*.jersey_name' => ['required', 'string', 'max:15', 'regex:/^[A-Za-z][A-Za-z .\'-]*$/'],
            'kids_details.*.jersey_number' => ['required', 'regex:/^[0-9]{1,3}$/'],
            'additional_jerseys.*.jersey_size' => 'required|in:XS,S,M,L,XL,XXL',
            'additional_jerseys.*.jersey_name' => ['required', 'string', 'max:15', 'regex:/^[A-Za-z][A-Za-z .\'-]*$/'],
            'additional_jerseys.*.jersey_number' => ['required', 'regex:/^[0-9]{1,3}$/'],
        ], [
            'payment_screenshot.required' => 'Please upload the screenshot of your QR payment.',
            'payment_screenshot.image' => 'Payment proof must be an image (JPG, PNG or WEBP).',
            'payment_screenshot.max' => 'Payment proof must not be larger than 5 MB.',
            'jersey_number.regex' => 'Jersey number must be 1 to 3 digits.',
            'jersey_name.regex' => 'Jersey name can only contain letters, spaces, dots, hyphens and apostrophes.',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }

        if ($request->payment_method === 'qr' && !$request->hasFile('payment_screenshot')) {
            return response()->json(['success' => false, 'message' => 'Validation failed', 'errors' => ['payment_screenshot' => ['Please upload the screenshot of your QR payment.']]], 422);
        }
        if ($request->payment_method === 'cash' && !$request->filled('email')) {
            return response()->json(['success' => false, 'message' => 'Validation failed', 'errors' => ['email' => ['Email is required for cash payment instructions.']]], 422);
        }

        $women = collect($request->input('women_details', []))->values()->all();
        $kids = collect($request->input('kids_details', []))->values()->all();
        $additionalJerseys = collect($request->input('additional_jerseys', []))->values()->all();
        $women = array_map(function (array $woman) {
            $woman['jersey_name'] = strtoupper(trim($woman['jersey_name']));
            return $woman;
        }, $women);
        $kids = array_map(function (array $kid) {
            $kid['jersey_name'] = strtoupper(trim($kid['jersey_name']));
            return $kid;
        }, $kids);
        $additionalJerseys = array_map(function (array $jersey) {
            $jersey['jersey_name'] = strtoupper(trim($jersey['jersey_name']));
            return $jersey;
        }, $additionalJerseys);
        if (count($women) > 20 || count($kids) > 20 || count($additionalJerseys) != (int) $request->additional_jersey_quantity) {
            return response()->json(['success' => false, 'message' => 'Please complete all participant and jersey details.'], 422);
        }
        $registrationFee = 1000;
        $totalAmount = $registrationFee + ((count($women) + count($kids)) * 500)
            + ((int) $request->food_coupon_quantity - 1) * 250
            + ((int) $request->additional_jersey_quantity * 250);

        DB::beginTransaction();
        try {
            // Re-check inside the transaction so two simultaneous submissions
            // cannot both pass the initial count check.
            if (Registration::lockForUpdate()->count() >= self::MAX_REGISTRATIONS) {
                DB::rollBack();

                return response()->json([
                    'success' => false,
                    'message' => $registrationLimitMessage,
                ], 422);
            }

            $profilePath = null;
            if ($request->hasFile('profile_image') && $request->file('profile_image')->isValid()) {
                $file = $request->file('profile_image');
                $filename = time() . '.' . $file->getClientOriginalExtension();
                $file->move(public_path('uploads/profile_images'), $filename);
                $profilePath = 'uploads/profile_images/' . $filename;
            }

            $paymentScreenshotPath = null;
            if ($request->hasFile('payment_screenshot')) {
                $file = $request->file('payment_screenshot');
                $filename = time() . '_' . Str::random(8) . '.' . $file->getClientOriginalExtension();
                $file->move(public_path('uploads/payment_screenshots'), $filename);
                $paymentScreenshotPath = 'uploads/payment_screenshots/' . $filename;
            }

            $registration = Registration::create([
                'customer_code' => $this->nextCustomerCode(),
                'profile_image' => $profilePath ?? null,
                'full_name' => $request->full_name,
                'house_number' => $request->house_number,
                'wing' => $request->wing,
                'contact_number' => $request->contact_number,
                'email' => $request->email,
                'team_category' => $request->team_category,
                'player_roles' => $request->player_roles,
                'tshirt_size' => $request->tshirt_size,
                'jersey_number' => $request->jersey_number,
                'jersey_name' => strtoupper(trim($request->jersey_name)),
                'is_owner' => $request->boolean('is_owner'),
                'is_sponsor' => $request->boolean('sponsor'),
                'agreement' => $request->agreement,
                'payment_screenshot' => $paymentScreenshotPath,
                'payment' => 'Pending',
                'women_details' => $women,
                'kids_details' => $kids,
                'additional_jerseys' => $additionalJerseys,
                'food_coupon_quantity' => $request->food_coupon_quantity,
                'additional_jersey_quantity' => $request->additional_jersey_quantity,
                'registration_fee' => $registrationFee,
                'total_amount' => $totalAmount,
                'payment_method' => $request->payment_method,
            ]);

            DB::commit();

            // Email 1: registration details (cash = payment pending, QR = under verification)
            $this->sendCricketMail($registration, CricketRegistrationMail::RECEIVED);

            return response()->json([
                'success' => true,
                'message' => 'Thank you for registering!',
                'data' => $registration,
                'customer_code' => $registration->customer_code
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Registration Error: ' . $e->getMessage());

            return response()->json([
                'success' => false,
                'message' => 'Error: ' . $e->getMessage()
            ], 500);
        }
    }

    public function storeTeam(Request $request)
    {
        // Validate input
        $validator = Validator::make($request->all(), [
            'group_name' => 'required|string|max:255',
            'user_name' => 'required|unique:teams,user_name|string|max:255',
            'profile_image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            $profilePath = null;
            if ($request->hasFile('profile_image') && $request->file('profile_image')->isValid()) {
                $file = $request->file('profile_image');
                $filename = time() . '.' . $file->getClientOriginalExtension();
                $file->move(public_path('uploads/profile_images'), $filename);
                $profilePath = 'uploads/profile_images/' . $filename;
            }

            $team = Team::create([
                'group_name' => $request->group_name,
                'user_name' => $request->user_name,
                'profile_image' => $profilePath,
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Successfully joined the team!',
                'data' => $team
            ]);
        } catch (\Exception $e) {
            Log::error('Team Store Error: ' . $e->getMessage());

            return response()->json([
                'success' => false,
                'message' => 'Error: ' . $e->getMessage()
            ], 500);
        }
    }

    public function getTeamMembers(Request $request)
    {
        $groupName = $request->group_name;

        try {
            $teamMembers = Team::where('group_name', $groupName)->get();

            return response()->json([
                'success' => true,
                'data' => $teamMembers
            ]);
        } catch (\Exception $e) {
            Log::error('Get Team Members Error: ' . $e->getMessage());

            return response()->json([
                'success' => false,
                'message' => 'Error fetching team members'
            ], 500);
        }
    }

    public function update(Request $request, $id)
    {
        $jerseyName = ['required', 'string', 'max:15', 'regex:/^[A-Za-z][A-Za-z .\'-]*$/'];
        $jerseyNumber = ['required', 'regex:/^[0-9]{1,3}$/'];
        $size = 'required|in:XS,S,M,L,XL,XXL,XXXL';

        $validator = Validator::make($request->all(), [
            'payment' => 'sometimes|required|in:pending,done,Pending,Done',
            'payment_method' => 'sometimes|required|in:qr,cash',
            'full_name' => 'sometimes|required|string|max:255',
            'house_number' => 'sometimes|required|string|max:255',
            'wing' => 'sometimes|required|string|max:255',
            'contact_number' => 'sometimes|required|regex:/^[0-9]{10}$/',
            'email' => 'sometimes|required|email|max:255|unique:registrations,email,' . (int) $id,
            'player_roles' => 'sometimes|required|string|max:255',
            'tshirt_size' => 'sometimes|' . $size,
            'jersey_number' => array_merge(['sometimes'], $jerseyNumber),
            'jersey_name' => array_merge(['sometimes'], $jerseyName),
            'is_owner' => 'sometimes|boolean',
            'is_sponsor' => 'sometimes|boolean',
            'food_coupon_quantity' => 'sometimes|required|integer|min:1|max:10',
            'women_details' => 'sometimes|array|max:20',
            'women_details.*.name' => 'required|string|max:255',
            'women_details.*.jersey_size' => $size,
            'women_details.*.jersey_name' => $jerseyName,
            'women_details.*.jersey_number' => $jerseyNumber,
            'kids_details' => 'sometimes|array|max:20',
            'kids_details.*.name' => 'required|string|max:255',
            'kids_details.*.age' => 'required|integer|min:1|max:18',
            'kids_details.*.jersey_size' => $size,
            'kids_details.*.jersey_name' => $jerseyName,
            'kids_details.*.jersey_number' => $jerseyNumber,
            'additional_jerseys' => 'sometimes|array|max:20',
            'additional_jerseys.*.jersey_size' => $size,
            'additional_jerseys.*.jersey_name' => $jerseyName,
            'additional_jerseys.*.jersey_number' => $jerseyNumber,
        ], [
            'contact_number.regex' => 'Contact number must be exactly 10 digits.',
            'email.unique' => 'Another registration already uses this email.',
            'jersey_number.regex' => 'Jersey number must be 1 to 3 digits.',
            'jersey_name.regex' => 'Jersey name can only contain letters, spaces, dots, hyphens and apostrophes.',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            $registration = Registration::findOrFail($id);

            $validatedData = $validator->validated();

            $previousPayment = $registration->payment;
            if (array_key_exists('payment', $validatedData)) {
                $validatedData['payment'] = ucfirst(strtolower($validatedData['payment']));
            }

            // Normalise jersey names to upper case, like the registration form does
            $upper = fn($rows) => array_values(array_map(function ($row) {
                $row['jersey_name'] = strtoupper(trim($row['jersey_name']));
                return $row;
            }, $rows ?? []));
            if (isset($validatedData['jersey_name'])) {
                $validatedData['jersey_name'] = strtoupper(trim($validatedData['jersey_name']));
            }
            foreach (['women_details', 'kids_details', 'additional_jerseys'] as $listKey) {
                if (array_key_exists($listKey, $validatedData)) {
                    $validatedData[$listKey] = $upper($validatedData[$listKey]);
                }
            }

            // Recalculate the amount whenever anything that affects it was edited
            if (array_intersect_key($validatedData, array_flip(['women_details', 'kids_details', 'additional_jerseys', 'food_coupon_quantity']))) {
                $women = $validatedData['women_details'] ?? $registration->women_details ?? [];
                $kids = $validatedData['kids_details'] ?? $registration->kids_details ?? [];
                $extraJerseys = $validatedData['additional_jerseys'] ?? $registration->additional_jerseys ?? [];
                $food = (int) ($validatedData['food_coupon_quantity'] ?? $registration->food_coupon_quantity ?? 1);
                $fee = (int) ($registration->registration_fee ?: 1000);

                $validatedData['additional_jersey_quantity'] = count($extraJerseys);
                $validatedData['total_amount'] = $fee
                    + (count($women) + count($kids)) * 500
                    + max(0, $food - 1) * 250
                    + count($extraJerseys) * 250;
            }

            if (empty($validatedData)) {
                return response()->json([
                    'success' => false,
                    'message' => 'No valid data provided for update.'
                ], 422);
            }

            $registration->update($validatedData);

            if (($validatedData['payment'] ?? null) === 'Done'
                && $previousPayment !== 'Done'
                && $registration->email
            ) {
                // Email 2: final confirmation once payment is verified
                $this->sendCricketMail($registration, CricketRegistrationMail::VERIFIED);
            }

            return response()->json([
                'success' => true,
                'message' => 'Registration details updated successfully!'
            ]);
        } catch (\Exception $e) {
            Log::error('Update Registration Error: ' . $e->getMessage());

            return response()->json([
                'success' => false,
                'message' => 'Error updating registration details'
            ], 500);
        }
    }

    public function destroy($id)
    {
        try {
            $registration = Registration::findOrFail($id);
            $registration->delete();

            return response()->json([
                'success' => true,
                'message' => 'Registration deleted successfully!'
            ]);
        } catch (\Exception $e) {
            Log::error('Delete Registration Error: ' . $e->getMessage());

            return response()->json([
                'success' => false,
                'message' => 'Error deleting registration'
            ], 500);
        }
    }

    public function export()
    {
        $registrations = Registration::all();
        $fileName = "registrations.csv";
        $headers = array(
            "Content-type"        => "text/csv",
            "Content-Disposition" => "attachment; filename=$fileName",
            "Pragma"              => "no-cache",
            "Cache-Control"       => "must-revalidate, post-check=0, pre-check=0",
            "Expires"             => "0"
        );

        $columns = array('Reservation Code', 'Full Name', 'Flat No', 'Wing', 'Contact No', 'Email', 'Team Category', 'Player Roles', 'T-Shirt Size', 'Jersey Number', 'Jersey Name', 'Women', 'Kids', 'Additional Jerseys', 'Food Coupons', 'Food Coupons (total to hand out)', 'Total Amount', 'Payment Method', 'Owner', 'Sponsor', 'Agreement', 'Payment Status', 'Payment Proof', 'Registered On');

        $callback = function () use ($registrations, $columns) {
            $file = fopen('php://output', 'w');
            fputcsv($file, $columns);

            foreach ($registrations as $registration) {
                $row['Reservation Code']  = $registration->customer_code;
                $row['Full Name']    = $registration->full_name;
                $row['Flat No']  = $registration->house_number;
                $row['Wing']  = $registration->wing;
                $row['Contact No']  = $registration->contact_number;
                $row['Email']  = $registration->email;
                $row['Team Category']  = $registration->team_category;
                $row['Player Roles']  = $registration->player_roles;
                $row['T-Shirt Size']  = $registration->tshirt_size;
                $row['Jersey Number']  = $registration->jersey_number;
                $row['Jersey Name']  = $registration->jersey_name;
                $row['Owner']  = $registration->is_owner ? 'Yes' : 'No';
                $row['Sponsor']  = $registration->is_sponsor ? 'Yes' : 'No';
                $row['Agreement']  = $registration->agreement ? 'Yes' : 'No';
                $row['Payment Status']  = ucfirst($registration->payment);

                fputcsv($file, array($row['Reservation Code'], $row['Full Name'], $row['Flat No'], $row['Wing'], $row['Contact No'], $row['Email'], $row['Team Category'], $row['Player Roles'], $row['T-Shirt Size'], $row['Jersey Number'], $row['Jersey Name'], count($registration->women_details ?? []), count($registration->kids_details ?? []), $registration->additional_jersey_quantity, $registration->foodCoupons()['label'], $registration->foodCoupons()['total'], $registration->total_amount, $registration->payment_method, $row['Owner'], $row['Sponsor'], $row['Agreement'], $row['Payment Status'], $registration->payment_screenshot ? asset($registration->payment_screenshot) : '', $registration->created_at?->copy()->timezone('Asia/Kolkata')->format('d M Y') ?? '')); // date in India time
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }


    public function editPlayerDetails(Request $request)
    {
        $validatedData = Validator::make($request->all(), [
            'wing' => 'required|string|max:255',
            'house_number' => 'required|string|max:255',
        ]);

        $registration = Registration::where('wing', $request->wing)
            ->where('house_number', $request->house_number)
            ->first();

        if ($registration) {
            return view('update-player-details', compact('registration'));
        } else {
            return redirect()->back()->with('error', 'Invalid wing or house number');
        }
    }

    public function updatePlayerDetails(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'profile_image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'full_name' => 'required|string|max:255',
            'tshirt_size' => 'required|string|in:XS,S,M,L,XL,XXL',
            'wing' => 'required|string|max:255',
            'house_number' => 'required|string|max:255',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            $registration = Registration::find($id);

            $validatedData = $validator->validated();

            if (empty($validatedData)) {
                return response()->json([
                    'success' => false,
                    'message' => 'No valid data provided for update.'
                ], 422);
            }

            $profilePath = null;
            if ($request->hasFile('profile_image') && $request->file('profile_image')->isValid()) {
                $file = $request->file('profile_image');
                $filename = time() . '.' . $file->getClientOriginalExtension();
                $file->move(public_path('uploads/profile_images'), $filename);
                $profilePath = 'uploads/profile_images/' . $filename;
                $registration->profile_image = $profilePath;
            }

            $registration->tshirt_size = $validatedData['tshirt_size'];
            $registration->save();

            return redirect()->route('register.form')->with('success', 'Player details updated successfully');
        } catch (\Exception $e) {
            Log::error('Update Registration Error: ' . $e->getMessage());

            return response()->json([
                'success' => false,
                'message' => 'Error updating player details'
            ], 500);
        }
    }

    /**
     * Next reservation code: highest existing VSH number + 1 (never reuses a deleted one).
     * Rows are locked inside the surrounding transaction so two simultaneous registrations
     * cannot get the same code.
     */
    private function nextCustomerCode(): string
    {
        $highest = Registration::where('customer_code', 'like', 'VSH%')
            ->lockForUpdate()
            ->pluck('customer_code')
            ->map(fn($code) => (int) preg_replace('/\D/', '', $code))
            ->max() ?? 0;

        return 'VSH' . str_pad((string) ($highest + 1), 4, '0', STR_PAD_LEFT);
    }

    /** Send a VSHPL cricket email from the cricket Gmail account; failures are logged, never thrown. */
    private function sendCricketMail(Registration $registration, string $type): void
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
