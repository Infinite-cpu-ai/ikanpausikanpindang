<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Support\SupabaseAuth;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthController extends Controller
{
    public function create(): View
    {
        return view('auth.login', ['event' => config('event')]);
    }

    /**
     * Exchange a Supabase access token for a Laravel session.
     */
    public function store(Request $request, SupabaseAuth $supabase): JsonResponse
    {
        $validated = $request->validate([
            'access_token' => ['required', 'string', 'max:4096'],
        ]);

        $identity = $supabase->userFromAccessToken($validated['access_token']);

        if ($identity === null) {
            return response()->json(['message' => 'Sesi login tidak valid. Coba masuk lagi.'], 401);
        }

        $user = User::firstWhere('supabase_id', $identity['id'])
            ?? User::firstWhere('email', $identity['email'])
            ?? new User(['name' => $identity['name']]);

        $user->fill([
            'supabase_id' => $identity['id'],
            'email' => $identity['email'],
        ]);
        $user->email_verified_at ??= now();

        if (in_array($identity['email'], config('services.supabase.admin_emails'), true)) {
            $user->role = User::ROLE_ADMIN;
        }

        $user->save();

        Auth::login($user);
        $request->session()->regenerate();

        return response()->json([
            'redirect' => $request->session()->pull('url.intended', route('registrations.create')),
        ]);
    }

    public function destroy(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return to_route('home');
    }
}
