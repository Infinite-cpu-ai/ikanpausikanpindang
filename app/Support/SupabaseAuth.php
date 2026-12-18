<?php

namespace App\Support;

use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Http;

class SupabaseAuth
{
    /**
     * Ask Supabase Auth who owns an access token.
     *
     * Supabase is the authority on the token, so the token is never decoded
     * locally. Returns null when it is invalid, expired or unverified.
     *
     * @return array{id: string, email: string, name: string}|null
     */
    public function userFromAccessToken(string $accessToken): ?array
    {
        try {
            $response = Http::baseUrl(rtrim((string) config('services.supabase.url'), '/'))
                ->connectTimeout(3)
                ->timeout(8)
                ->withHeaders(['apikey' => (string) config('services.supabase.anon_key')])
                ->withToken($accessToken)
                ->acceptJson()
                ->get('/auth/v1/user');
        } catch (ConnectionException) {
            return null;
        }

        if ($response->failed()) {
            return null;
        }

        $id = $response->json('id');
        $email = $response->json('email');

        if (! is_string($id) || ! is_string($email) || $response->json('email_confirmed_at') === null) {
            return null;
        }

        $name = $response->json('user_metadata.username')
            ?? $response->json('user_metadata.full_name')
            ?? $response->json('user_metadata.name')
            ?? str($email)->before('@')->toString();

        return ['id' => $id, 'email' => strtolower($email), 'name' => (string) $name];
    }
}
