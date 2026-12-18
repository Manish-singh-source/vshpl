<?php

namespace App\Http\Controllers;

use Laravolt\Avatar\Avatar;
use App\Models\Registration;
use App\Models\Team;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\{DB, Log, Mail, Validator};
use Illuminate\Support\Str;

class RegistrationController extends Controller
{
    public function store(Request $request)
    {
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
            'sponsor_pdf' => 'nullable|file|mimes:pdf|max:2048',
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
            $profilePath = null;
            if ($request->hasFile('profile_image') && $request->file('profile_image')->isValid()) {
                $file = $request->file('profile_image');
                $filename = time() . '.' . $file->getClientOriginalExtension();
                $file->move(public_path('uploads/profile_images'), $filename);
                $profilePath = 'uploads/profile_images/' . $filename;
            }

            $sponsorPdfPath = null;
            if ($request->hasFile('sponsor_pdf') && $request->file('sponsor_pdf')->isValid()) {
                $file = $request->file('sponsor_pdf');
                $filename = time() . '.' . $file->getClientOriginalExtension();
                $file->move(public_path('uploads/sponsor_pdfs'), $filename);
                $sponsorPdfPath = 'uploads/sponsor_pdfs/' . $filename;
            }

            $paymentScreenshotPath = null;
            if ($request->hasFile('payment_screenshot')) {
                $file = $request->file('payment_screenshot');
                $filename = time() . '_' . Str::random(8) . '.' . $file->getClientOriginalExtension();
                $file->move(public_path('uploads/payment_screenshots'), $filename);
                $paymentScreenshotPath = 'uploads/payment_screenshots/' . $filename;
            }

            $registration = Registration::create([
                'customer_code' => 'VSH' . str_pad(Registration::count() + 1, 4, '0', STR_PAD_LEFT),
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
                'agreement' => $request->agreement,
                'sponsor_pdf' => $sponsorPdfPath,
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

            if ($request->payment_method === 'cash' && $request->filled('email')) {
                $womenCount = count($women);
                $kidsCount = count($kids);
                $additionalFoodCoupons = max(0, (int) $request->food_coupon_quantity - 1);
                $womenAmount = $womenCount * 500;
                $kidsAmount = $kidsCount * 500;
                $additionalJerseyAmount = (int) $request->additional_jersey_quantity * 250;
                $additionalFoodAmount = $additionalFoodCoupons * 250;
                $womanLines = collect($women)->map(function ($woman) {
                    return "{$woman['name']} - Jersey {$woman['jersey_name']} / Size {$woman['jersey_size']} / #{$woman['jersey_number']}";
                })->implode("\n  ");
                $kidLines = collect($kids)->map(function ($kid) {
                    return "{$kid['name']} ({$kid['age']} yrs) - Jersey {$kid['jersey_name']} / Size {$kid['jersey_size']} / #{$kid['jersey_number']}";
                })->implode("\n  ");
                $additionalJerseyLines = collect($additionalJerseys)->map(function ($jersey) {
                    return "Jersey {$jersey['jersey_name']} / Size {$jersey['jersey_size']} / #{$jersey['jersey_number']}";
                })->implode("\n  ");
                $womanLines = $womanLines ?: 'None';
                $kidLines = $kidLines ?: 'None';
                $additionalJerseyLines = $additionalJerseyLines ?: 'None';
                $emailBody = "Hello {$registration->full_name},\n\n"
                    . "Thank you for registering for the VSHPL Cricket Registration.\n\n"
                    . "Reservation code: {$registration->customer_code}\n\n"
                    . "Payment breakdown:\n\n"
                    . "Jersey and food selections:\n"
                    . "- Main jersey: {$registration->jersey_name} / Size {$registration->tshirt_size} / #{$registration->jersey_number} (included)\n"
                    . "- Women:\n  {$womanLines}\n"
                    . "- Kids:\n  {$kidLines}\n"
                    . "- Additional jerseys:\n  {$additionalJerseyLines}\n"
                    . "- Food coupons selected: {$request->food_coupon_quantity} total (1 included + {$additionalFoodCoupons} additional)\n\n"
                    . "Charges:\n"
                    . "- Base cricket registration: Rs 1,000\n"
                    . "- Included jersey: 1\n"
                    . "- Included food coupon: 1\n"
                    . "- Women registered: {$womenCount} x Rs 500 = Rs {$womenAmount}\n"
                    . "- Kids registered: {$kidsCount} x Rs 500 = Rs {$kidsAmount}\n"
                    . "- Additional jerseys: {$request->additional_jersey_quantity} x Rs 250 = Rs {$additionalJerseyAmount}\n"
                    . "- Additional food coupons: {$additionalFoodCoupons} x Rs 250 = Rs {$additionalFoodAmount}\n\n"
                    . "Total amount payable in cash: Rs {$totalAmount}\n\n"
                    . "Please pay this amount in cash to complete your cricket registration.\n\n"
                    . "Regards,\n"
                    . "VSHPL Cricket Team\n"
                    . "support@technofra.com";

                Mail::raw($emailBody, function ($message) use ($request) {
                    $message->to($request->email)->subject('VSHPL Cricket Registration - Cash Payment Required');
                });
            }

            DB::commit();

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
        $validator = Validator::make($request->all(), [
            'payment' => 'sometimes|required|in:pending,done,Pending,Done',
            'tshirt_size' => 'sometimes|required|string|in:XS,S,M,L,XL,XXL',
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

            if (empty($validatedData)) {
                return response()->json([
                    'success' => false,
                    'message' => 'No valid data provided for update.'
                ], 422);
            }

            $registration->update($validatedData);

            if (($validatedData['payment'] ?? null) === 'Done'
                && $previousPayment !== 'Done'
                && $registration->email) {
                try {
                    Mail::raw(
                        "Hello {$registration->full_name},\n\n"
                        . "Your VSHPL Cricket Registration is successful and has been verified.\n\n"
                        . "Reservation code: {$registration->customer_code}\n"
                        . "Payment status: Done\n\n"
                        . "Thank you for registering.\n\n"
                        . "Regards,\nVSHPL Cricket Team\n"
                        . "support@technofra.com",
                        function ($message) use ($registration) {
                            $message->to($registration->email)
                                ->subject('VSHPL Cricket Registration Verified');
                        }
                    );
                } catch (\Throwable $mailException) {
                    Log::error('Registration verification email failed: ' . $mailException->getMessage());
                }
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

        $columns = array('Reservation Code', 'Full Name', 'Flat No', 'Wing', 'Contact No', 'Email', 'Team Category', 'Player Roles', 'T-Shirt Size', 'Jersey Number', 'Jersey Name', 'Women', 'Kids', 'Additional Jerseys', 'Food Coupons', 'Total Amount', 'Payment Method', 'Owner', 'Agreement', 'Payment Status', 'Payment Proof');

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
                $row['Agreement']  = $registration->agreement ? 'Yes' : 'No';
                $row['Payment Status']  = ucfirst($registration->payment);

                fputcsv($file, array($row['Reservation Code'], $row['Full Name'], $row['Flat No'], $row['Wing'], $row['Contact No'], $row['Email'], $row['Team Category'], $row['Player Roles'], $row['T-Shirt Size'], $row['Jersey Number'], $row['Jersey Name'], count($registration->women_details ?? []), count($registration->kids_details ?? []), $registration->additional_jersey_quantity, $registration->food_coupon_quantity, $registration->total_amount, $registration->payment_method, $row['Owner'], $row['Agreement'], $row['Payment Status'], $registration->payment_screenshot ? asset($registration->payment_screenshot) : ''));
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
}
