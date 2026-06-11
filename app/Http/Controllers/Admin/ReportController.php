<?php
// ✅ LOCALIZAÇÃO: app/Http/Controllers/Admin/ReportController.php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Compra;
use App\Models\Pedido;
use App\Models\Utilizador;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Response;

class ReportController extends Controller
{
    public function index()
    {
        $dados = $this->getDados();
        return view('admin.relatorios.index', compact('dados'));
    }

    public function superIndex()
    {
        $dados = $this->getDados();
        return view('superadmin.relatorios.index', compact('dados'));
    }

    public function vendas(Request $request)
    {
        $de  = $request->get('de', now()->startOfMonth()->toDateString());
        $ate = $request->get('ate', now()->toDateString());

        $vendas = Compra::whereBetween('criado_em', [$de, $ate])
                        ->where('estado', 'entregue')
                        ->selectRaw('DATE(criado_em) as dia, SUM(total) as total, COUNT(*) as pedidos')
                        ->groupBy('dia')
                        ->orderBy('dia')
                        ->get();

        return view('admin.relatorios.vendas', compact('vendas', 'de', 'ate'));
    }

    public function financeiro(Request $request)
    {
        $ano   = $request->get('ano', date('Y'));
        $dados = DB::table('compras')
                   ->selectRaw('MONTH(criado_em) as mes, SUM(total) as receita, SUM(taxa_entrega) as taxas, COUNT(*) as pedidos')
                   ->whereYear('criado_em', $ano)
                   ->where('estado', 'entregue')
                   ->groupBy('mes')
                   ->orderBy('mes')
                   ->get();

        return view('superadmin.relatorios.financeiro', compact('dados', 'ano'));
    }

    public function export(Request $request)
    {
        $compras = Compra::with('utilizador')
                         ->whereBetween('criado_em', [
                             $request->get('de', now()->startOfMonth()),
                             $request->get('ate', now()),
                         ])
                         ->orderByDesc('criado_em')
                         ->get();

        $csv = "Código,Cliente,Subtotal,Taxa Entrega,Total,Zona,Pagamento,Estado,Data\n";
        foreach ($compras as $c) {
            $csv .= "\"{$c->codigo}\",\"{$c->utilizador->nome} {$c->utilizador->apelido}\",{$c->subtotal},{$c->taxa_entrega},{$c->total},\"{$c->zona_entrega}\",{$c->metodo_pagamento},{$c->estado},{$c->criado_em}\n";
        }

        return Response::make($csv, 200, [
            'Content-Type'        => 'text/csv',
            'Content-Disposition' => 'attachment; filename="relatorio_wowow_' . date('Y-m-d') . '.csv"',
        ]);
    }

    private function getDados(): array
    {
        return [
            'total_vendas'     => Compra::where('estado', 'entregue')->sum('total'),
            'total_pedidos'    => Compra::count(),
            'pedidos_entregues'=> Compra::where('estado', 'entregue')->count(),
            'pedidos_cancelados'=> Compra::where('estado', 'cancelado')->count(),
            'novos_clientes'   => Utilizador::where('role_id', 4)->whereMonth('criado_em', now()->month)->count(),
            'ticket_medio'     => Compra::where('estado', 'entregue')->avg('total') ?? 0,
        ];
    }
}
