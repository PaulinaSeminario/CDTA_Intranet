<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Services\WordPressService;

class LoginController extends Controller
{
    public function showLoginForm()
    {
        return view('welcome');
    }

    public function login(Request $request, WordPressService $wp)
    {
        // Validación
        $request->validate([
            'username' => 'required',
            'password' => 'required',
        ]);

        // Intento de login en Laravel
        if (Auth::attempt($request->only('username', 'password'))) {

            // Regenerar la sesión
            $request->session()->regenerate();

            // --- LOGIN EN WORDPRESS (SSO) ---
            $wpLogin = $wp->loginToWordPress(
                $request->username,
                $request->password
            );

            if (!$wpLogin) {
                return back()->withErrors([
                    'login_error' => 'No se pudo iniciar sesión en WordPress.',
                ]);
            }

            // Guardar token WP en sesión
            session(['wp_token' => $wpLogin['token']]);

            // Normalizar rol
            $role = trim(strtolower(Auth::user()->tipo_rol));

            // Redirección según rol (con tus nuevos nombres de vistas)
            return match ($role) {
                'administrador' => view('dashboards.admin'),
                'gestor'        => view('dashboards.gestor'),     // antes gestor.blade.php
                'editor'        => view('dashboards.editorwp'),     // antes editor.blade.php
                default         => redirect()->route('login')->withErrors([
                    'login_error' => 'Rol inválido o no reconocido.',
                ]),
            };
        }

        // Si falla login
        return back()->withErrors([
            'login_error' => 'Usuario o contraseña incorrectos.',
        ]);
    }

    public function logout()
    {
        Auth::logout();
        return redirect('/');
    }
}
