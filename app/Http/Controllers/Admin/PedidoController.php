<?php
// ✅ LOCALIZAÇÃO: app/Http/Controllers/Admin/PedidoController.php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pedido;
use App\Models\Estafeta;
use Illuminate\Http\Request;

class PedidoController extends Controller
{
    public function index(Request $request)
    {
        $query = Pedido::with(['cliente', 'estafeta', 'compra'])->orderByDesc('data_pedido');

        if ($request->filled('estado'))  $query->where('estado', $request->estado);
        if ($request->filled('zona'))    $query->where('destino_zona', $request->zona);
        if ($request->filled('search'))  $query->where('codigo', 'like', "%{$request->search}%");

        $pedidos   = $query->paginate(15);
        $estafetas = Estafeta::where('disponivel', true)->with('utilizador')->get();

        return view('admin.pedidos.index', compact('pedidos', 'estafetas'));
    }

    public function show($id)
    {
        $pedido = Pedido::with(['cliente', 'estafeta.utilizador', 'compra.itens.produto'])->findOrFail($id);
        return view('admin.pedidos.show', compact('pedido'));
    }

    public function update(Request $request, $id)
    {
        $request->validate(['estado' => 'required|in:pendente,atribuido,a_caminho,entregue,cancelado']);
        $pedido = Pedido::findOrFail($id);
        $pedido->update(['estado' => $request->estado]);
        if ($request->estado === 'entregue') {
            $pedido->update(['data_entregue' => now()]);
        }
        return back()->with('sucesso', 'Pedido actualizado.');
    }

    public function destroy($id)
    {
        Pedido::findOrFail($id)->update(['estado' => 'cancelado']);
        return back()->with('sucesso', 'Pedido cancelado.');
    }

    public function atribuirEstafeta(Request $request, $id)
    {
        $request->validate(['estafeta_id' => 'required|exists:estafetas,id']);
        $pedido = Pedido::findOrFail($id);
        $pedido->update([
            'estafeta_id' => $request->estafeta_id,
            'estado'      => 'atribuido',
        ]);
        return back()->with('sucesso', 'Estafeta atribuído com sucesso.');
    }
}
