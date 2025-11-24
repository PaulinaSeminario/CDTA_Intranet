<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;

class WPController extends Controller
{


    public function nuevaNoticia()
{
    $token = session('wp_token');

    if (!$token) {
        return redirect()->route('login')->withErrors([
            'login_error' => 'No hay token de WordPress'
        ]);
    }

    return redirect()->away("http://localhost/wordpress/wp-admin/post-new.php?jwt=$token");
}

public function editarNoticias()
{
    $token = session('wp_token');

    if (!$token) {
        return redirect()->route('login')->withErrors([
            'login_error' => 'No hay token de WordPress'
        ]);
    }

    return redirect()->away("http://localhost/wordpress/wp-admin/edit.php?post_type=post&jwt=$token");
}

public function verNoticias()
{
    $token = session('wp_token');

    if (!$token) {
        return redirect()->route('login')->withErrors([
            'login_error' => 'No hay token de WordPress'
        ]);
    }

    return redirect()->away("http://localhost/wordpress/noticias/?jwt=$token");
}


    public function editorNoticias()
    {
        $user = Auth::user();

        // Usar mismo username/password que Laravel
        $username = $user->username;
        $password = request()->input('password') ?? '123456';

        // 1) Obtener token JWT
        $response = Http::asForm()->post('http://localhost/wordpress/index.php/wp-json/jwt-auth/v1/token', [
            'username' => $username,
            'password' => $password
        ]);

        if ($response->failed()) {
            return back()->withErrors(['error' => 'No se pudo autenticar con WordPress']);
        }

        $token = $response->json()['token'];

        // 2) Redirección al editor de WordPress
        $url = "http://localhost/wordpress/wp-admin/post-new.php?jwt={$token}";

        return redirect()->away($url);
    }
}
