<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

class WordPressService
{
    public function loginToWordPress($username, $password)
    {
        $url = "http://localhost/wordpress/index.php/wp-json/jwt-auth/v1/token";

        $response = Http::post($url, [
            'username' => $username,
            'password' => $password,
        ]);

        if ($response->failed()) {
            return null;
        }

        return $response->json();
    }
}
