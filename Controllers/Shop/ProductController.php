<?php
// ✅ LOCALIZAÇÃO: app/Http/Controllers/Shop/ProductController.php

namespace App\Http\Controllers\Shop;

use App\Http\Controllers\Controller;
use App\Models\Produto;
use App\Models\Categoria;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $query = Produto::with('categoria')->activo()->comStock();

        if ($request->filled('categoria'))  $query->where('categoria_id', $request->categoria);
        if ($request->filled('search'))     $query->where('nome', 'like', "%{$request->search}%");
        if ($request->filled('ordenar')) {
            match($request->ordenar) {
                'preco_asc'  => $query->orderBy('preco', 'asc'),
                'preco_desc' => $query->orderBy('preco', 'desc'),
                'popular'    => $query->orderByDesc('total_vendas'),
                default      => $query->orderByDesc('criado_em'),
            };
        }

        $produtos   = $query->paginate(12);
        $categorias = Categoria::all();

        return view('compras', compact('produtos', 'categorias'));
    }

    public function show($id)
    {
        $produto    = Produto::with(['categoria', 'avaliacoes'])->findOrFail($id);
        $relacionados = Produto::where('categoria_id', $produto->categoria_id)
                               ->where('id', '!=', $id)
                               ->activo()->limit(4)->get();
        return view('shop.produto', compact('produto', 'relacionados'));
    }

    public function byCategory($slug)
    {
        $categoria = Categoria::where('slug', $slug)->firstOrFail();
        $produtos  = Produto::where('categoria_id', $categoria->id)->activo()->comStock()->paginate(12);
        $categorias = Categoria::all();
        return view('compras', compact('produtos', 'categorias', 'categoria'));
    }
}
