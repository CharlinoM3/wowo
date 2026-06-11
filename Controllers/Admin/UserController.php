<?php
// ✅ LOCALIZAÇÃO: app/Http/Controllers/Admin/UserController.php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Utilizador;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $query = Utilizador::where('role_id', 4)->orderByDesc('criado_em');

        if ($request->filled('search')) {
            $query->where(function($q) use ($request) {
                $q->where('nome', 'like', "%{$request->search}%")
                  ->orWhere('email', 'like', "%{$request->search}%")
                  ->orWhere('telefone', 'like', "%{$request->search}%");
            });
        }
        if ($request->filled('estado')) $query->where('estado', $request->estado);
        if ($request->filled('zona'))   $query->where('zona', $request->zona);

        $utilizadores = $query->paginate(15);

        return view('admin.utilizadores.index', compact('utilizadores'));
    }

    public function show($id)
    {
        $utilizador = Utilizador::with('compras')->findOrFail($id);
        return view('admin.utilizadores.show', compact('utilizador'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nome'     => 'required|string|max:80',
            'apelido'  => 'required|string|max:80',
            'telefone' => 'required|string|max:20',
            'zona'     => 'nullable|string|max:60',
        ]);

        $utilizador = Utilizador::findOrFail($id);
        $utilizador->update($request->only(['nome','apelido','telefone','zona','morada']));

        return back()->with('sucesso', 'Utilizador actualizado.');
    }

    public function destroy($id)
    {
        $utilizador = Utilizador::findOrFail($id);
        $utilizador->update(['estado' => 'inactivo']);
        return back()->with('sucesso', 'Utilizador desactivado.');
    }

    public function bloquear(Request $request, $id)
    {
        $utilizador = Utilizador::findOrFail($id);
        $novoEstado = $utilizador->estado === 'bloqueado' ? 'activo' : 'bloqueado';
        $utilizador->update(['estado' => $novoEstado]);
        $msg = $novoEstado === 'bloqueado' ? 'Utilizador bloqueado.' : 'Utilizador desbloqueado.';
        return back()->with('sucesso', $msg);
    }
}
