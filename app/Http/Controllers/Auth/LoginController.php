<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    public function showLoginForm()
    {
        return view('welcome');
    }

 public function login(Request $request)
{
    $request->validate([
        'username' => 'required',
        'password' => 'required',
    ]);

    if (Auth::attempt($request->only('username', 'password'))) {
        $request->session()->regenerate(); // 🔥 Esto es clave
        return redirect()->route('dashboard');
    }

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
