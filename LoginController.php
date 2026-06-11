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
            if ($request->expectsJson()) {
                return response()->json(['success' => false, 'message' => 'Email ou senha incorrectos.']);
            }
            return back()->withErrors(['email' => 'Email ou senha incorrectos.'])->withInput();
        }

        if ($utilizador->estado !== 'activo') {
            if ($request->expectsJson()) {
                return response()->json(['success' => false, 'message' => 'Conta bloqueada ou inactiva.']);
            }
            return back()->withErrors(['email' => 'Conta bloqueada ou inactiva.']);
        }

        Auth::login($utilizador, $request->boolean('lembrar'));

        $redirect = $this->getRedirectUrl($utilizador);

        if ($request->expectsJson()) {
            return response()->json([
                'success'  => true,
                'name'     => $utilizador->nome,
                'role'     => $utilizador->role_id,
                'redirect' => $redirect,
            ]);
        }

        return redirect($redirect);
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
        return view('login');
    }

    public function register(Request $request)
    {
        $request->validate([
            'nome'     => 'required|string|max:80',
            'apelido'  => 'required|string|max:80',
            'email'    => 'required|email|unique:utilizadores,email',
            'telefone' => 'required|string|max:20',
            'senha'    => 'required|string|min:6',
        ]);

        $utilizador = Utilizador::create([
            'nome'       => $request->nome,
            'apelido'    => $request->apelido,
            'email'      => $request->email,
            'telefone'   => $request->telefone,
            'zona'       => $request->zona,
            'senha_hash' => Hash::make($request->senha),
            'role_id'    => 4,
            'estado'     => 'activo',
        ]);

        Auth::login($utilizador);

        if ($request->expectsJson()) {
            return response()->json([
                'success'  => true,
                'name'     => $utilizador->nome,
                'redirect' => route('shop.index'),
            ]);
        }

        return redirect()->route('shop.index');
    }

    private function getRedirectUrl($user): string
    {
        if ($user->isSuperAdmin()) return '/super-admin';
        if ($user->isAdmin())      return '/admin';
        if ($user->isEstafeta())   return '/estafeta';
        return '/loja';
    }

    private function redirectByRole()
    {
        return redirect($this->getRedirectUrl(Auth::user()));
    }
}
