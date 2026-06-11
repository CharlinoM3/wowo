<?php
// ✅ LOCALIZAÇÃO: app/Http/Controllers/Admin/DashboardController.php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Compra;
use App\Models\Utilizador;
use App\Models\Pedido;
use App\Models\Estafeta;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $stats        = $this->getStats();
        $ultimasCompras = Compra::with('utilizador')->orderByDesc('criado_em')->limit(8)->get();
        return view('admin.dashboard', compact('stats', 'ultimasCompras'));
    }

    public function superIndex()
    {
        $stats          = $this->getStats();
        $graficoMes     = $this->getMonthlyChart();
        $ultimasCompras = Compra::with('utilizador')->orderByDesc('criado_em')->limit(8)->get();
        return view('superadmin.dashboard', compact('stats', 'graficoMes', 'ultimasCompras'));
    }

    private function getStats(): array
    {
        return [
            'receita_total'    => Compra::where('estado', 'entregue')->sum('total'),
            'pedidos_hoje'     => Pedido::whereDate('data_pedido', today())->count(),
            'users_activos'    => Utilizador::where('estado', 'activo')->where('role_id', 4)->count(),
            'estafetas_online' => Estafeta::where('estado', '!=', 'offline')->count(),
            'compras_pendentes'=> Compra::where('estado', 'pendente')->count(),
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

    public function saveSettings(Request $request)
    {
        foreach ($request->except('_token') as $key => $value) {
            \App\Models\Setting::updateOrCreate(['chave' => $key], ['valor' => $value]);
        }
        return back()->with('sucesso', 'Definições guardadas.');
    }
}
