<?php
// ============================================================
//  app/Http/Controllers/Shop/OrderController.php
// ============================================================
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
            'nome'           => 'required|string|max:80',
            'telefone'       => 'required|string|max:20',
            'zona_entrega'   => 'required|string|max:60',
            'morada_entrega' => 'required|string',
            'data_entrega'   => 'required|date|after_or_equal:today',
            'hora_entrega'   => 'required|string',
            'metodo_pagamento' => 'required|in:multicaixa,transferencia,dinheiro,express',
        ]);

        $cart = session('cart', []);
        if (empty($cart)) return back()->with('erro', 'Carrinho vazio.');

        $subtotal = collect($cart)->sum(fn($i) => $i['preco'] * $i['qty']);
        $taxaEntrega = 1500;
        $total = $subtotal + $taxaEntrega;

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
                    'compra_id'   => $compra->id,
                    'produto_id'  => $item['id'],
                    'quantidade'  => $item['qty'],
                    'preco_unit'  => $item['preco'],
                    'subtotal'    => $item['preco'] * $item['qty'],
                ]);
                // Baixar stock
                Produto::where('id', $item['id'])->decrement('stock', $item['qty']);
            }

            // Criar pedido de entrega automático
            Pedido::create([
                'codigo'          => 'PD-' . strtoupper(Str::random(5)),
                'compra_id'       => $compra->id,
                'cliente_id'      => Auth::id(),
                'origem_morada'   => 'Armazém Wowow — Luanda',
                'destino_morada'  => $request->morada_entrega,
                'destino_zona'    => $request->zona_entrega,
                'taxa'            => $taxaEntrega,
                'estado'          => 'pendente',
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


// ============================================================
//  app/Http/Controllers/Admin/CompraController.php
// ============================================================
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Compra;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Response;

class CompraController extends Controller
{
    public function index(Request $request)
    {
        $query = Compra::with(['utilizador', 'itens.produto'])
                        ->orderByDesc('criado_em');

        if ($request->filled('estado'))   $query->where('estado', $request->estado);
        if ($request->filled('zona'))     $query->where('zona_entrega', $request->zona);
        if ($request->filled('data'))     $query->whereDate('criado_em', $request->data);
        if ($request->filled('search'))   $query->where(function($q) use ($request) {
            $q->where('codigo', 'like', "%{$request->search}%")
              ->orWhereHas('utilizador', fn($u) => $u->where('nome', 'like', "%{$request->search}%"));
        });

        $compras = $query->paginate(15);
        $stats = [
            'pendentes'     => Compra::where('estado', 'pendente')->count(),
            'a_processar'   => Compra::where('estado', 'a_processar')->count(),
            'entregues'     => Compra::where('estado', 'entregue')->count(),
            'canceladas'    => Compra::where('estado', 'cancelado')->count(),
            'receita_hoje'  => Compra::whereDate('criado_em', today())->where('estado','entregue')->sum('total'),
        ];
        return view('admin.compras.index', compact('compras', 'stats'));
    }

    public function show($id)
    {
        $compra = Compra::with(['utilizador', 'itens.produto', 'pedido.estafeta'])->findOrFail($id);
        return view('admin.compras.show', compact('compra'));
    }

    public function updateEstado(Request $request, $id)
    {
        $request->validate(['estado' => 'required|in:pendente,a_processar,a_entregar,entregue,cancelado']);
        $compra = Compra::findOrFail($id);
        $compra->update(['estado' => $request->estado]);
        return back()->with('sucesso', "Estado actualizado para: {$request->estado}");
    }

    public function destroy($id)
    {
        $compra = Compra::findOrFail($id);
        $compra->update(['estado' => 'cancelado', 'cancelado_motivo' => 'Cancelado pelo admin']);
        return back()->with('sucesso', 'Compra cancelada.');
    }

    public function exportCSV(Request $request)
    {
        $compras = Compra::with('utilizador')->orderByDesc('criado_em')->get();
        $csv = "Código,Cliente,Total,Zona,Pagamento,Estado,Data\n";
        foreach ($compras as $c) {
            $csv .= "\"{$c->codigo}\",\"{$c->utilizador->nome}\",{$c->total},\"{$c->zona_entrega}\",{$c->metodo_pagamento},{$c->estado},{$c->criado_em}\n";
        }
        return Response::make($csv, 200, [
            'Content-Type'        => 'text/csv',
            'Content-Disposition' => 'attachment; filename="compras_wowow_' . date('Y-m-d') . '.csv"',
        ]);
    }
}


// ============================================================
//  app/Http/Controllers/Admin/DashboardController.php
// ============================================================
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Compra;
use App\Models\Utilizador;
use App\Models\Pedido;
use App\Models\Estafeta;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = $this->getStats();
        $ultimasCompras = Compra::with('utilizador')->orderByDesc('criado_em')->limit(8)->get();
        return view('admin.dashboard', compact('stats', 'ultimasCompras'));
    }

    public function superIndex()
    {
        $stats = $this->getStats();
        $graficoMes = $this->getMonthlyChart();
        $ultimasCompras = Compra::with('utilizador')->orderByDesc('criado_em')->limit(8)->get();
        return view('superadmin.dashboard', compact('stats', 'graficoMes', 'ultimasCompras'));
    }

    private function getStats(): array
    {
        return [
            'receita_total'   => Compra::where('estado','entregue')->sum('total'),
            'pedidos_hoje'    => Pedido::whereDate('data_pedido', today())->count(),
            'users_activos'   => Utilizador::where('estado','activo')->where('role_id', 4)->count(),
            'estafetas_online'=> Estafeta::where('estado','!=','offline')->count(),
            'compras_pendentes'=> Compra::where('estado','pendente')->count(),
        ];
    }

    private function getMonthlyChart(): array
    {
        return DB::table('compras')
            ->selectRaw('MONTH(criado_em) as mes, SUM(total) as total, COUNT(*) as pedidos')
            ->whereYear('criado_em', date('Y'))
            ->where('estado', 'entregue')
            ->groupBy('mes')
            ->orderBy('mes')
            ->get()
            ->toArray();
    }

    public function apiStats()
    {
        return response()->json($this->getStats());
    }

    public function apiChart()
    {
        return response()->json($this->getMonthlyChart());
    }

    public function saveSettings(\Illuminate\Http\Request $request)
    {
        // Guardar em config ou tabela de settings
        foreach ($request->except('_token') as $key => $value) {
            \App\Models\Setting::updateOrCreate(['chave' => $key], ['valor' => $value]);
        }
        return back()->with('sucesso', 'Definições guardadas.');
    }
}
