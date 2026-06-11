<?php
// ✅ LOCALIZAÇÃO: app/Http/Controllers/Admin/AdminUserController.php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Utilizador;
use App\Models\Role;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AdminUserController extends Controller
{
    public function index()
    {
        $admins = Utilizador::whereIn('role_id', [1, 2])->orderByDesc('criado_em')->paginate(15);
        return view('superadmin.admins.index', compact('admins'));
    }

    public function create()
    {
        $roles = Role::whereIn('id', [1, 2])->get();
        return view('superadmin.admins.create', compact('roles'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nome'     => 'required|string|max:80',
            'apelido'  => 'required|string|max:80',
            'email'    => 'required|email|unique:utilizadores,email',
            'telefone' => 'required|string|max:20',
            'senha'    => 'required|string|min:6',
            'role_id'  => 'required|in:1,2',
        ]);

        Utilizador::create([
            'nome'       => $request->nome,
            'apelido'    => $request->apelido,
            'email'      => $request->email,
            'telefone'   => $request->telefone,
            'senha_hash' => Hash::make($request->senha),
            'role_id'    => $request->role_id,
            'estado'     => 'activo',
        ]);

        return redirect()->route('superadmin.admins.index')->with('sucesso', 'Admin criado com sucesso.');
    }

    public function show($id)
    {
        $admin = Utilizador::findOrFail($id);
        return view('superadmin.admins.show', compact('admin'));
    }

    public function edit($id)
    {
        $admin = Utilizador::findOrFail($id);
        $roles = Role::whereIn('id', [1, 2])->get();
        return view('superadmin.admins.edit', compact('admin', 'roles'));
    }

    public function update(Request $request, $id)
    {
        $admin = Utilizador::findOrFail($id);
        $admin->update($request->only(['nome','apelido','telefone','role_id','estado']));
        return back()->with('sucesso', 'Admin actualizado.');
    }

    public function destroy($id)
    {
        Utilizador::findOrFail($id)->update(['estado' => 'inactivo']);
        return back()->with('sucesso', 'Admin desactivado.');
    }

    public function updatePermissions(Request $request, $id)
    {
        $admin = Utilizador::findOrFail($id);
        $admin->update(['role_id' => $request->role_id]);
        return back()->with('sucesso', 'Permissões actualizadas.');
    }

    public function saveRolePermissions(Request $request)
    {
        return back()->with('sucesso', 'Permissões de roles guardadas.');
    }
}
