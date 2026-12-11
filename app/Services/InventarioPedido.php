<?php

namespace App\Services;

use App\Models\Ingrediente;
use App\Models\Pedido;
use Illuminate\Validation\ValidationException;

class InventarioPedido
{
    public function actualizar(Pedido $pedido, int $usuarioId): void
    {
        $consumo = [];
        $detalles = $pedido->detalles()->with('producto.recetas')->get();

        foreach ($detalles as $detalle) {
            foreach ($detalle->producto->recetas as $receta) {
                $id = $receta->ingrediente_id;
                $consumo[$id] = ($consumo[$id] ?? 0)
                    + $receta->cantidadEnMilesimas() * $detalle->cantidad;
            }
        }

        $this->ajustar($pedido, $usuarioId, $consumo);
    }

    public function devolver(Pedido $pedido, int $usuarioId): void
    {
        $this->ajustar($pedido, $usuarioId, []);
    }

    public function consumoRegistrado(Pedido $pedido): array
    {
        $consumo = [];

        foreach ($pedido->movimientosInventario()->get() as $movimiento) {
            $id = $movimiento->ingrediente_id;
            $cantidad = $this->milesimas($movimiento->cantidad);
            $consumo[$id] = ($consumo[$id] ?? 0)
                + ($movimiento->tipo === 'salida' ? $cantidad : -$cantidad);
        }

        return $consumo;
    }

    // El pedido debe estar en la misma transacción que estos movimientos.
    private function ajustar(Pedido $pedido, int $usuarioId, array $consumo): void
    {
        $ajustes = $consumo;
        foreach ($this->consumoRegistrado($pedido) as $id => $registrado) {
            $ajustes[$id] = ($ajustes[$id] ?? 0) - $registrado;
        }

        $ajustes = array_filter($ajustes);
        if ($ajustes === []) {
            return;
        }

        $ingredientes = Ingrediente::whereKey(array_keys($ajustes))
            ->orderBy('id')
            ->lockForUpdate()
            ->get();

        foreach ($ingredientes as $ingrediente) {
            $ajuste = $ajustes[$ingrediente->id];
            $disponible = $ingrediente->existenciaEnMilesimas();
            $nuevoSaldo = $disponible - $ajuste;
            $unidad = $ingrediente->unidad_medida;

            if ($ajuste > 0 && $nuevoSaldo < 0) {
                $requerido = $this->decimal($ajuste);
                throw ValidationException::withMessages([
                    'inventario' => "Existencias insuficientes de {$ingrediente->nombre}. "
                        ."Disponible: {$ingrediente->cantidad_disponible} {$unidad}. "
                        ."Cantidad por descontar: {$requerido} {$unidad}.",
                ]);
            }

            if ($nuevoSaldo > 9999999999) {
                throw ValidationException::withMessages([
                    'inventario' => "La devolución de {$ingrediente->nombre} supera la existencia máxima permitida.",
                ]);
            }

            $ingrediente->update(['cantidad_disponible' => $this->decimal($nuevoSaldo)]);
            $pedido->movimientosInventario()->create([
                'ingrediente_id' => $ingrediente->id,
                'tipo' => $ajuste > 0 ? 'salida' : 'entrada',
                'cantidad' => $this->decimal(abs($ajuste)),
                'motivo' => $ajuste > 0 ? "Consumo del pedido #{$pedido->id}" : "Devolución del pedido #{$pedido->id}",
                'user_id' => $usuarioId,
            ]);
        }
    }

    private function milesimas(string $cantidad): int
    {
        return (int) round((float) $cantidad * 1000);
    }

    private function decimal(int $cantidad): string
    {
        return number_format($cantidad / 1000, 3, '.', '');
    }
}
