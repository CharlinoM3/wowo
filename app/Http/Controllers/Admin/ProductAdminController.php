<?php
// ✅ LOCALIZAÇÃO: app/Http/Controllers/Admin/ProductAdminController.php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Produto;
use App\Models\Categoria;
use Illuminate\Http\Request;

class ProductAdminController extends Controller
{
    public function index(Request $request)
    {
        $query = Produto::with('categoria')->orderByDesc('criado_em');

        if ($request->filled('search'))    $query->where('nome', 'like', "%{$request->search}%");
        if ($request->filled('categoria')) $query->where('categoria_id', $request->categoria);
        if ($request->filled('estado'))    $query->where('activo', $request->estado === 'activo');

        $produtos   = $query->paginate(15);
        $categorias = Categoria::all();

        return view('admin.produtos.index', compact('produtos', 'categorias'));
    }

    public function create()
    {
        $categorias = Categoria::all();
        return view('admin.produtos.create', compact('categorias'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nome'         => 'required|string|max:120',
            'descricao'    => 'nullable|string',
            'categoria_id' => 'required|exists:categorias,id',
            'preco'        => 'required|numeric|min:0',
            'preco_antigo' => 'nullable|numeric|min:0',
            'stock'        => 'required|integer|min:0',
            'emoji'        => 'nullable|string|max:10',
            'badge'        => 'nullable|string|max:30',
        ]);

        Produto::create([
            ...$request->only(['nome','descricao','categoria_id','preco','preco_antigo','stock','emoji','badge']),
            'activo'     => $request->boolean('activo'),
            'criado_por' => auth()->id(),
        ]);

        return redirect()->route('admin.produtos.index')->with('sucesso', 'Produto criado com sucesso.');
    }

    public function show($id)
    {
        $produto = Produto::with('categoria')->findOrFail($id);
        return view('admin.produtos.show', compact('produto'));
    }

    public function edit($id)
    {
        $produto    = Produto::findOrFail($id);
        $categorias = Categoria::all();
        return view('admin.produtos.edit', compact('produto', 'categorias'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nome'         => 'required|string|max:120',
            'categoria_id' => 'required|exists:categorias,id',
            'preco'        => 'required|numeric|min:0',
            'stock'        => 'required|integer|min:0',
        ]);

        $produto = Produto::findOrFail($id);
        $produto->update([
            ...$request->only(['nome','descricao','categoria_id','preco','preco_antigo','stock','emoji','badge']),
            'activo' => $request->boolean('activo'),
        ]);

        return redirect()->route('admin.produtos.index')->with('sucesso', 'Produto actualizado.');
    }

    public function destroy($id)
    {
        Produto::findOrFail($id)->update(['activo' => false]);
        return back()->with('sucesso', 'Produto desactivado.');
    }
}
