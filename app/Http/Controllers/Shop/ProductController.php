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

        $produtos   = $query->paginate(12);
        $categorias = Categoria::all();

        $produtosJs = $produtos->map(function($p) {
            return [
                'id'       => $p->id,
                'name'     => $p->nome,
                'cat'      => $p->categoria ? $p->categoria->slug : 'outros',
                'emoji' => strip_tags($p->emoji ?? ''),
                'price'    => (int) $p->preco,
                'oldPrice' => $p->preco_antigo ? (int) $p->preco_antigo : null,
                'rating'   => (float) ($p->avaliacao_med ?? 4.5),
                'reviews'  => (int) ($p->total_reviews ?? 0),
                'badge'    => $p->badge,
                'desc'     => $p->descricao ?? '',
            ];
        });

        return view('compras', compact('produtos', 'categorias', 'produtosJs'));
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
