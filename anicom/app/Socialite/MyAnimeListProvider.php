<?php

namespace App\Socialite;

use Laravel\Socialite\Two\AbstractProvider;
use Laravel\Socialite\Two\ProviderInterface;
use Laravel\Socialite\Two\User;
use Illuminate\Support\Str;

class MyAnimeListProvider extends AbstractProvider implements ProviderInterface
{
    protected function getAuthUrl($state)
    {
        // Pastikan URL berujung /authorize
        return $this->buildAuthUrlFromBase('https://myanimelist.net/v1/oauth2/authorize', $state);
    }

    protected function getTokenUrl()
    {
        return 'https://myanimelist.net/v1/oauth2/token';
    }

    protected function getUserByToken($token)
    {
        $response = $this->getHttpClient()->get('https://api.myanimelist.net/v2/users/@me', [
            'headers' => [
                'Authorization' => 'Bearer ' . $token,
            ],
            'query' => [
                'fields' => 'id,name,picture,gender,birthday,location,joined_at'
            ]
        ]);

        return json_decode($response->getBody(), true);
    }

    protected function mapUserToObject(array $user)
    {
        return (new User)->setRaw($user)->map([
            'id'       => $user['id'],
            'nickname' => $user['name'],
            'name'     => $user['name'],
            'avatar'   => $user['picture'] ?? null,
        ]);
    }

    /**
     * PENTING: Override fungsi ini untuk mengirim parameter code_verifier.
     * MyAnimeList WAJIB menerima 'code_verifier' saat penukaran token.
     */
    protected function getTokenFields($code)
    {
        return array_merge(parent::getTokenFields($code), [
            'grant_type' => 'authorization_code',
            // Kita ambil verifier langsung dari session
            'code_verifier' => $this->request->session()->pull('state_verify'), 
        ]);
    }

    /**
     * PENTING: Override untuk memaksa metode 'plain'.
     * Default Socialite adalah S256, tapi MAL mintanya plain.
     */
    protected function getCodeFields($state = null)
    {
        // Generate random string
        $verifier = Str::random(128);
        
        // Simpan ke session dengan nama kunci 'state_verify' agar bisa diambil nanti
        $this->request->session()->put('state_verify', $verifier);

        $fields = parent::getCodeFields($state);

        // Timpa field PKCE standar
        $fields['code_challenge'] = $verifier; // Challenge = Verifier (karena plain)
        $fields['code_challenge_method'] = 'plain';

        return $fields;
    }
}

