<?php
// ✅ LOCALIZAÇÃO: app/Http/Controllers/Auth/LoginController.php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Utilizador;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class LoginController extends Controller
{
    public function showLoginForm()
    {
        if (Auth::check()) return $this->redirectByRole();
        return view('login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'senha' => 'required|string',
        ]);

        $utilizador = Utilizador::where('email', $request->email)->first();

        if (!$utilizador || !Hash::check($request->senha, $utilizador->senha_hash)) {
            return back()->withErrors(['email' => 'Email ou senha incorrectos.'])->withInput();
        }

        if ($utilizador->estado !== 'activo') {
            return back()->withErrors(['email' => 'Conta bloqueada ou inactiva.']);
        }

        Auth::login($utilizador, $request->boolean('lembrar'));

        return $this->redirectByRole();
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('login');
    }

    public function showRegisterForm()
    {
        return view('registar');
    }

    public function register(Request $request)
    {
        $request->validate([
            'nome'     => 'required|string|max:80',
            'apelido'  => 'required|string|max:80',
            'email'    => 'required|email|unique:utilizadores,email',
            'telefone' => 'required|string|max:20',
            'senha'    => 'required|string|min:6|confirmed',
        ]);

        $utilizador = Utilizador::create([
            'nome'       => $request->nome,
            'apelido'    => $request->apelido,
            'email'      => $request->email,
            'telefone'   => $request->telefone,
            'senha_hash' => Hash::make($request->senha),
            'role_id'    => 4, // cliente
            'estado'     => 'activo',
        ]);

        Auth::login($utilizador);

        return redirect()->route('shop.index');
    }

    private function redirectByRole()
    {
        $user = Auth::user();
        if ($user->isSuperAdmin()) return redirect()->route('superadmin.dashboard');
        if ($user->isAdmin())      return redirect()->route('admin.dashboard');
        if ($user->isEstafeta())   return redirect()->route('estafeta.dashboard');
        return redirect()->route('shop.index');
    }
}
