<?php

namespace App\Http\Controllers;

use App\Models\Pedido;
use Illuminate\Http\Request;

class CocinaController extends Controller
{
    // Panel principal de cocina: pedidos pendientes y en preparación
    public function index()
    {
        $pendientes = Pedido::with(['mesa', 'detalles.producto', 'detalles.salsas'])
            ->where('estado', 'pendiente')
            ->orderBy('created_at')
            ->get();

        $enPreparacion = Pedido::with(['mesa', 'detalles.producto', 'detalles.salsas'])
            ->where('estado', 'en_preparacion')
            ->orderBy('created_at')
            ->get();

        return view('cocina.index', compact('pendientes', 'enPreparacion'));
    }

    // Avanzar estado: pendiente → en_preparacion, en_preparacion → listo
    public function avanzarEstado(Request $request, Pedido $pedido)
    {
        $transiciones = [
            'pendiente'      => 'en_preparacion',
            'en_preparacion' => 'listo',
        ];

        if (!array_key_exists($pedido->estado, $transiciones)) {
            return back()->with('error', 'Este pedido no puede avanzar de estado desde cocina.');
        }

        $pedido->update(['estado' => $transiciones[$pedido->estado]]);

        return back()->with('success', "Pedido #{$pedido->id} actualizado a: {$pedido->estadoEtiqueta()}.");
    }
}
