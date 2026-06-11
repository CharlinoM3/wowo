<?php
// ✅ LOCALIZAÇÃO: app/Http/Controllers/Admin/CompraController.php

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

        if ($request->filled('estado'))  $query->where('estado', $request->estado);
        if ($request->filled('zona'))    $query->where('zona_entrega', $request->zona);
        if ($request->filled('data'))    $query->whereDate('criado_em', $request->data);
        if ($request->filled('search'))  $query->where(function ($q) use ($request) {
            $q->where('codigo', 'like', "%{$request->search}%")
              ->orWhereHas('utilizador', fn($u) => $u->where('nome', 'like', "%{$request->search}%"));
        });

        $compras = $query->paginate(15);
        $stats = [
            'pendentes'    => Compra::where('estado', 'pendente')->count(),
            'a_processar'  => Compra::where('estado', 'a_processar')->count(),
            'entregues'    => Compra::where('estado', 'entregue')->count(),
            'canceladas'   => Compra::where('estado', 'cancelado')->count(),
            'receita_hoje' => Compra::whereDate('criado_em', today())->where('estado', 'entregue')->sum('total'),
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
