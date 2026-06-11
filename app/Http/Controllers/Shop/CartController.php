<?php
// ✅ LOCALIZAÇÃO: app/Http/Controllers/Shop/CartController.php

namespace App\Http\Controllers\Shop;

use App\Http\Controllers\Controller;
use App\Models\Produto;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function index()
    {
        $cart     = session('cart', []);
        $subtotal = collect($cart)->sum(fn($i) => $i['preco'] * $i['qty']);
        return view('shop.cart', compact('cart', 'subtotal'));
    }

    public function add(Request $request)
    {
        $request->validate(['produto_id' => 'required|exists:produtos,id', 'qty' => 'integer|min:1']);

        $produto = Produto::findOrFail($request->produto_id);
        $cart    = session('cart', []);
        $id      = $produto->id;

        if (isset($cart[$id])) {
            $cart[$id]['qty'] += $request->qty ?? 1;
        } else {
            $cart[$id] = [
                'id'    => $produto->id,
                'nome'  => $produto->nome,
                'preco' => $produto->preco,
                'emoji' => $produto->emoji,
                'qty'   => $request->qty ?? 1,
            ];
        }

        session(['cart' => $cart]);

        return response()->json([
            'sucesso' => true,
            'total'   => count($cart),
            'mensagem'=> "{$produto->nome} adicionado ao carrinho!",
        ]);
    }

    public function remove(Request $request)
    {
        $cart = session('cart', []);
        unset($cart[$request->produto_id]);
        session(['cart' => $cart]);

        return response()->json(['sucesso' => true, 'total' => count($cart)]);
    }

    public function updateQty(Request $request)
    {
        $cart = session('cart', []);
        $id   = $request->produto_id;

        if (isset($cart[$id])) {
            $cart[$id]['qty'] = max(1, (int) $request->qty);
            session(['cart' => $cart]);
        }

        $subtotal = collect($cart)->sum(fn($i) => $i['preco'] * $i['qty']);

        return response()->json(['sucesso' => true, 'subtotal' => $subtotal]);
    }
}
