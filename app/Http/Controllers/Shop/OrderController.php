<?php
// ✅ LOCALIZAÇÃO: app/Http/Controllers/Shop/OrderController.php

namespace App\Http\Controllers\Shop;

use App\Http\Controllers\Controller;
use App\Models\Compra;
use App\Models\CompraItem;
use App\Models\Produto;
use App\Models\Pedido;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class OrderController extends Controller
{
    /** Página de checkout */
    public function checkout()
    {
        $cart = session('cart', []);
        if (empty($cart)) return redirect()->route('shop.index');
        $subtotal = collect($cart)->sum(fn($i) => $i['preco'] * $i['qty']);
        return view('shop.checkout', compact('cart', 'subtotal'));
    }

    /** Guardar nova compra */
    public function store(Request $request)
    {
        $request->validate([
            'nome'             => 'required|string|max:80',
            'telefone'         => 'required|string|max:20',
            'zona_entrega'     => 'required|string|max:60',
            'morada_entrega'   => 'required|string',
            'data_entrega'     => 'required|date|after_or_equal:today',
            'hora_entrega'     => 'required|string',
            'metodo_pagamento' => 'required|in:multicaixa,transferencia,dinheiro,express',
        ]);

        $cart = session('cart', []);
        if (empty($cart)) return back()->with('erro', 'Carrinho vazio.');

        $subtotal    = collect($cart)->sum(fn($i) => $i['preco'] * $i['qty']);
        $taxaEntrega = 1500;
        $total       = $subtotal + $taxaEntrega;

        DB::beginTransaction();
        try {
            $compra = Compra::create([
                'codigo'           => 'WW-' . strtoupper(Str::random(6)),
                'utilizador_id'    => Auth::id(),
                'subtotal'         => $subtotal,
                'taxa_entrega'     => $taxaEntrega,
                'total'            => $total,
                'metodo_pagamento' => $request->metodo_pagamento,
                'zona_entrega'     => $request->zona_entrega,
                'morada_entrega'   => $request->morada_entrega,
                'data_entrega'     => $request->data_entrega,
                'hora_entrega'     => $request->hora_entrega,
                'observacoes'      => $request->observacoes,
                'estado'           => 'pendente',
            ]);

            foreach ($cart as $item) {
                CompraItem::create([
                    'compra_id'  => $compra->id,
                    'produto_id' => $item['id'],
                    'quantidade' => $item['qty'],
                    'preco_unit' => $item['preco'],
                    'subtotal'   => $item['preco'] * $item['qty'],
                ]);
                Produto::where('id', $item['id'])->decrement('stock', $item['qty']);
            }

            Pedido::create([
                'codigo'         => 'PD-' . strtoupper(Str::random(5)),
                'compra_id'      => $compra->id,
                'cliente_id'     => Auth::id(),
                'origem_morada'  => 'Armazém Wowow — Luanda',
                'destino_morada' => $request->morada_entrega,
                'destino_zona'   => $request->zona_entrega,
                'taxa'           => $taxaEntrega,
                'estado'         => 'pendente',
            ]);

            session()->forget('cart');
            DB::commit();

            return redirect()->route('shop.confirmation', $compra->codigo);
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('erro', 'Erro ao processar compra. Tente novamente.');
        }
    }

    /** Página de confirmação */
    public function confirmation($code)
    {
        $compra = Compra::where('codigo', $code)
                        ->where('utilizador_id', Auth::id())
                        ->with('itens.produto')
                        ->firstOrFail();
        return view('shop.confirmation', compact('compra'));
    }

    /** Histórico de compras do cliente */
    public function myOrders()
    {
        $compras = Compra::where('utilizador_id', Auth::id())
                         ->with('itens')
                         ->orderByDesc('criado_em')
                         ->paginate(10);
        return view('shop.my_orders', compact('compras'));
    }
}
