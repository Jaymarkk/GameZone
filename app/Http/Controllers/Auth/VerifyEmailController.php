<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Auth\Events\Verified;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class VerifyEmailController extends Controller
{
    public function __invoke(Request $request): RedirectResponse
    {
        $user = User::findOrFail($request->route('id'));

        // Check if the email is already verified
        if ($user->hasVerifiedEmail()) {
            return redirect()->route('login')
                ->with('status', 'Your email is already verified. You may now log in.');
        }

        // Validate the email verification hash
        if (!hash_equals(
            sha1($user->getEmailForVerification()),
            (string) $request->route('hash')
        )) {
            return redirect()->route('login')
                ->with('error', 'Invalid email verification link.');
        }

        // Mark the email as verified
        if ($user->markEmailAsVerified()) {
            event(new Verified($user));
        }

        // Confirm the verification was saved
        if (!$user->fresh()->hasVerifiedEmail()) {
            return redirect()->route('login')
                ->with('error', 'Email verification failed. Please try again.');
        }

        return redirect()->route('login')
            ->with('status', 'Email verified successfully! You may now log in.');
    }
}
