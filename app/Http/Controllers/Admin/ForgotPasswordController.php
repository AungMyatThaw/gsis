<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Mail\ForgotPasswordOtpMail;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\View\View;

class ForgotPasswordController extends Controller
{
    /**
     * Display the admin forgot-password page.
     */
    public function show(): View|RedirectResponse
    {
        if (Auth::check()) {
            return redirect()->route('admin.home.index');
        }

        return view('pages.admin.forgot-password');
    }

    /**
     * Generate a 6-digit OTP and send it to the admin's email address.
     */
    public function sendOtp(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'email' => ['required', 'email'],
        ]);

        $user = User::where('email', $validated['email'])
            ->whereIn('role', ['super_admin', 'page_admin'])
            ->first();

        if ($user === null) {
            return response()->json([
                'message' => 'No admin account found with this email address.',
            ], 422);
        }

        $otp = str_pad((string) random_int(0, 999999), 6, '0', STR_PAD_LEFT);

        DB::table('password_reset_tokens')->updateOrInsert(
            ['email' => $user->email],
            [
                'token' => Hash::make($otp),
                'created_at' => now(),
            ]
        );

        $request->session()->forget('forgot_password_verified_email');

        Mail::to($user->email)->send(new ForgotPasswordOtpMail($otp, $user->name));

        return response()->json([
            'message' => 'A 6-digit OTP code has been sent to your email.',
        ]);
    }

    /**
     * Verify the 6-digit OTP submitted by the admin.
     */
    public function verifyOtp(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'email' => ['required', 'email'],
            'otp' => ['required', 'digits:6'],
        ]);

        $record = DB::table('password_reset_tokens')
            ->where('email', $validated['email'])
            ->first();

        $isExpired = $record === null
            || $record->created_at === null
            || Carbon::parse($record->created_at)->lt(now()->subMinutes(10));

        if ($isExpired || ! Hash::check($validated['otp'], $record->token)) {
            return response()->json([
                'message' => 'Invalid or expired OTP code.',
            ], 422);
        }

        $request->session()->put('forgot_password_verified_email', $validated['email']);

        return response()->json([
            'message' => 'OTP verified successfully.',
        ]);
    }

    /**
     * Reset the admin password after OTP verification.
     */
    public function resetPassword(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string', 'min:6', 'confirmed'],
        ]);

        if ($request->session()->get('forgot_password_verified_email') !== $validated['email']) {
            return response()->json([
                'message' => 'Please verify your OTP code first.',
            ], 422);
        }

        $user = User::where('email', $validated['email'])
            ->whereIn('role', ['super_admin', 'page_admin'])
            ->first();

        if ($user === null) {
            return response()->json([
                'message' => 'Admin account not found.',
            ], 422);
        }

        $user->update([
            'password' => Hash::make($validated['password']),
        ]);

        DB::table('password_reset_tokens')
            ->where('email', $user->email)
            ->delete();

        $request->session()->forget('forgot_password_verified_email');

        return response()->json([
            'message' => 'Your password has been reset successfully.',
        ]);
    }
}
