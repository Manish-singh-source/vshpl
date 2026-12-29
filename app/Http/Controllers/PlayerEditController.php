<?php

namespace App\Http\Controllers;

use App\Models\Registration;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

/**
 * Public /vshpl page. While registration is closed, a player enters their
 * registered email or mobile number and edits their own photo, payment screenshot and jersey size.
 * Nothing else is shown or saved. Each lookup opens the form once under a
 * random token; the session maps that token to the entry, so a form can only save
 * its own entry and a refresh or new visit starts at the lookup step again.
 */
class PlayerEditController extends Controller
{
    /** Same sizes as the admin edit window (dashboard.blade.php and RegistrationController::update) */
    private const SIZES = ['XS', 'S', 'M', 'L', 'XL', 'XXL', 'XXXL'];

    /** Session: token => registration id, for every form opened in this session */
    private const EDITS = 'vshpl_edits';

    /** Session: token of the form to show on the next page load only */
    private const OPEN = 'vshpl_edit_open';

    public function show(Request $request)
    {
        if (config('vshpl.registration_open')) {
            return view('index');
        }

        $token = $request->session()->pull(self::OPEN);

        // Personal details: do not let the browser keep a copy of this page
        return response()
            ->view('vshpl-edit', ['registration' => $this->find($request, $token), 'editToken' => $token, 'sizes' => self::SIZES])
            ->header('Cache-Control', 'no-store, private');
    }

    public function lookup(Request $request): JsonResponse
    {
        $request->validate(['contact' => 'required|string|max:255'], [
            'contact.*' => 'Enter your registered email or mobile number.',
        ]);

        $contact = trim($request->contact);
        $isEmail = str_contains($contact, '@');

        if ($isEmail) {
            $matches = Registration::whereRaw('LOWER(email) = ?', [Str::lower($contact)])->limit(1)->get();
        } else {
            // Accept 98765 43210, 098765-43210 and +91 98765 43210
            $mobile = preg_replace('/^(?:\+?91|0)(?=\d{10}$)/', '', preg_replace('/[\s()-]+/', '', $contact));
            if (!preg_match('/^\d{10}$/', $mobile)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Enter a valid email address or 10-digit mobile number.',
                ], 422);
            }
            $matches = Registration::where('contact_number', $mobile)->limit(2)->get();
        }

        if ($matches->isEmpty()) {
            return response()->json([
                'success' => false,
                'message' => 'No registration was found. Please use the email or mobile number you registered with.',
            ], 404);
        }

        // Mobile numbers are not unique (e.g. one family phone), so never guess which player it is
        if ($matches->count() > 1) {
            return response()->json([
                'success' => false,
                'message' => 'More than one player uses this mobile number. Please enter your registered email instead.',
            ], 409);
        }

        $registration = $matches->first();

        $token = Str::random(40);
        $request->session()->put(self::EDITS . '.' . $token, $registration->id);
        $request->session()->put(self::OPEN, $token);

        return response()->json(['success' => true]);
    }

    public function update(Request $request): JsonResponse
    {
        $token = $request->input('edit_token');
        $registration = $this->find($request, $token);
        if (!$registration) {
            return response()->json([
                'success' => false,
                'message' => 'Your editing session has ended. Please reload the page and enter your email or mobile number again.',
            ], 403);
        }

        // Only these fields are saved; anything else sent is ignored. A screenshot does not
        // change the payment status or method: the admin still verifies it.
        $data = $request->validate([
            'profile_image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            'payment_screenshot' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:5120',
            'tshirt_size' => 'required|in:' . implode(',', self::SIZES),
        ], [
            'profile_image.*' => 'Please choose a JPG or PNG photo, up to 2 MB.',
            'payment_screenshot.*' => 'Please choose a JPG or PNG screenshot, up to 5 MB.',
            'tshirt_size.*' => 'Please select your jersey size.',
        ]);

        try {
            foreach (['profile_image' => 'uploads/profile_images', 'payment_screenshot' => 'uploads/payment_screenshots'] as $field => $folder) {
                unset($data[$field]); // nothing chosen: keep the current image
                if ($request->hasFile($field)) {
                    $file = $request->file($field);
                    $filename = time() . '_' . Str::random(8) . '.' . $file->extension();
                    $file->move(public_path($folder), $filename);
                    $data[$field] = $folder . '/' . $filename;
                }
            }

            $registration->update($data);
        } catch (\Throwable $e) {
            Log::error("Player edit failed for {$registration->customer_code}: " . $e->getMessage());

            return response()->json([
                'success' => false,
                'message' => 'Your changes could not be saved. Please try again.',
            ], 500);
        }

        $request->session()->forget(self::EDITS . '.' . $token);

        return response()->json(['success' => true]);
    }

    private function find(Request $request, mixed $token): ?Registration
    {
        $id = is_string($token) ? ($request->session()->get(self::EDITS, [])[$token] ?? null) : null;

        return $id ? Registration::find($id) : null;
    }
}
