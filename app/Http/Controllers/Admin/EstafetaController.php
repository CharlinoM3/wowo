<?php
// ✅ LOCALIZAÇÃO: app/Http/Controllers/Admin/EstafetaController.php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Estafeta;
use App\Models\Utilizador;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class EstafetaController extends Controller
{
    public function index(Request $request)
    {
        $query = Estafeta::with('utilizador')->orderByDesc('criado_em');

        if ($request->filled('estado'))  $query->where('estado', $request->estado);
        if ($request->filled('zona'))    $query->where('zona_principal', $request->zona);
        if ($request->filled('search'))  $query->whereHas('utilizador', fn($q) =>
            $q->where('nome', 'like', "%{$request->search}%")
        );

        $estafetas = $query->paginate(15);
        return view('admin.estafetas.index', compact('estafetas'));
    }

    public function create()
    {
        return view('admin.estafetas.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nome'          => 'required|string|max:80',
            'apelido'       => 'required|string|max:80',
            'email'         => 'required|email|unique:utilizadores,email',
            'telefone'      => 'required|string|max:20',
            'senha'         => 'required|string|min:6',
            'tipo_veiculo'  => 'required|in:moto,bicicleta,carro,pe',
            'matricula'     => 'nullable|string|max:20',
            'bi_numero'     => 'nullable|string|max:20',
            'zona_principal'=> 'required|string|max:60',
        ]);

        $utilizador = Utilizador::create([
            'nome'       => $request->nome,
            'apelido'    => $request->apelido,
            'email'      => $request->email,
            'telefone'   => $request->telefone,
            'senha_hash' => Hash::make($request->senha),
            'role_id'    => 3,
            'estado'     => 'activo',
        ]);

        Estafeta::create([
            'utilizador_id'  => $utilizador->id,
            'tipo_veiculo'   => $request->tipo_veiculo,
            'matricula'      => $request->matricula,
            'bi_numero'      => $request->bi_numero,
            'zona_principal' => $request->zona_principal,
            'disponivel'     => true,
            'estado'         => 'disponivel',
        ]);

        return redirect()->route('admin.estafetas.index')->with('sucesso', 'Estafeta criado com sucesso.');
    }

    public function show($id)
    {
        $estafeta = Estafeta::with(['utilizador', 'pedidos'])->findOrFail($id);
        return view('admin.estafetas.show', compact('estafeta'));
    }

    public function edit($id)
    {
        $estafeta = Estafeta::with('utilizador')->findOrFail($id);
        return view('admin.estafetas.edit', compact('estafeta'));
    }

    public function update(Request $request, $id)
    {
        $estafeta = Estafeta::with('utilizador')->findOrFail($id);

        $estafeta->update($request->only(['tipo_veiculo','matricula','zona_principal','disponivel','estado']));
        $estafeta->utilizador->update($request->only(['nome','apelido','telefone','zona']));

        return redirect()->route('admin.estafetas.index')->with('sucesso', 'Estafeta actualizado.');
    }

    public function destroy($id)
    {
        $estafeta = Estafeta::with('utilizador')->findOrFail($id);
        $estafeta->utilizador->update(['estado' => 'inactivo']);
        $estafeta->update(['disponivel' => false, 'estado' => 'offline']);
        return back()->with('sucesso', 'Estafeta desactivado.');
    }
}
