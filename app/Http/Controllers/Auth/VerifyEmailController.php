<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Auth\Events\Verified;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class VerifyEmailController extends Controller
{
    public function __invoke(Request $request): RedirectResponse
    {
        $user = $request->user();

        Log::info('GameZone verification started', [
            'logged_in_user_id' => $user?->id,
            'route_user_id' => $request->route('id'),
            'email_verified_at_before' => $user?->email_verified_at,
        ]);

        if (!$user) {
            Log::error('Verification failed: no authenticated user.');

            return redirect()->route('login');
        }

        if ((string) $user->getKey() !== (string) $request->route('id')) {
            Log::error('Verification failed: user ID mismatch.');

            return redirect()->route('verification.notice')
                ->with('error', 'Invalid verification link.');
        }

        if (!hash_equals(
            sha1($user->getEmailForVerification()),
            (string) $request->route('hash')
        )) {
            Log::error('Verification failed: hash mismatch.');

            return redirect()->route('verification.notice')
                ->with('error', 'Invalid verification link.');
        }

        if (!$user->hasVerifiedEmail()) {
            $result = $user->markEmailAsVerified();

            Log::info('GameZone verification update result', [
                'result' => $result,
                'email_verified_at_after' => $user->fresh()->email_verified_at,
            ]);

            if ($result) {
                event(new Verified($user));
            }
        }

        $verifiedUser = $user->fresh();

        Log::info('GameZone final verification status', [
            'email_verified_at' => $verifiedUser->email_verified_at,
            'is_verified' => $verifiedUser->hasVerifiedEmail(),
        ]);

        if (!$verifiedUser->hasVerifiedEmail()) {
            return redirect()->route('verification.notice')
                ->with('error', 'Verification failed. Please try again.');
        }

        auth()->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')
            ->with('status', 'Email verified successfully! You may now log in.');
    }
}