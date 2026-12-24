<?php

namespace App\Http\Controllers;

use App\Models\Registration;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

/**
 * Public /vshpl page. While registration is closed, a player enters their
 * registered email and edits their own photo and basic details. Role, jersey and
 * guest details are not shown. Each email lookup opens the form once under a
 * random token; the session maps that token to the entry, so a form can only save
 * its own entry and a refresh or new visit starts at the email step again.
 */
class PlayerEditController extends Controller
{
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
            ->view('vshpl-edit', ['registration' => $this->find($request, $token), 'editToken' => $token])
            ->header('Cache-Control', 'no-store, private');
    }

    public function lookup(Request $request): JsonResponse
    {
        $request->validate(['email' => 'required|string|email|max:255'], [
            'email.*' => 'Enter a valid email address.',
        ]);

        $registration = Registration::whereRaw('LOWER(email) = ?', [Str::lower(trim($request->email))])->first();

        if (!$registration) {
            return response()->json([
                'success' => false,
                'message' => 'No registration was found for this email. Please use the email you registered with.',
            ], 404);
        }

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
                'message' => 'Your editing session has ended. Please reload the page and enter your email again.',
            ], 403);
        }

        // Only these fields are saved; role, jersey, guests and payment are ignored if sent
        $data = $request->validate([
            'profile_image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            'full_name' => 'required|string|max:255',
            'contact_number' => 'required|regex:/^[0-9]{10}$/',
            'wing' => 'required|in:A,B,C,D,E',
            'house_number' => 'required|string|max:255',
        ], [
            'contact_number.regex' => 'Mobile number must be exactly 10 digits.',
            'profile_image.*' => 'Please choose a JPG or PNG photo, up to 2 MB.',
        ]);

        try {
            unset($data['profile_image']);
            if ($request->hasFile('profile_image')) {
                $file = $request->file('profile_image');
                $filename = time() . '_' . Str::random(8) . '.' . $file->extension();
                $file->move(public_path('uploads/profile_images'), $filename);
                $data['profile_image'] = 'uploads/profile_images/' . $filename;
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
