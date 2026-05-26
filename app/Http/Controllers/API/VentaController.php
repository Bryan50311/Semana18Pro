<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\Producto;
use App\Models\Venta;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class VentaController extends Controller
{
    /**
     * Display a listing of sales.
     */
    public function index(): JsonResponse
    {
        $ventas = Venta::with('producto')->orderBy('created_at', 'desc')->get();
        return response()->json($ventas);
    }

    /**
     * Store a newly created sale in storage.
     */
    public function store(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'producto_id' => 'required|exists:productos,id',
            'cantidad' => 'required|integer|min:1',
        ], [
            'producto_id.required' => 'El producto es requerido.',
            'producto_id.exists' => 'El producto seleccionado no existe.',
            'cantidad.required' => 'La cantidad es requerida.',
            'cantidad.integer' => 'La cantidad debe ser un número entero.',
            'cantidad.min' => 'La cantidad debe ser de al menos 1.',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            $resultado = DB::transaction(function () use ($request) {
                $producto = Producto::lockForUpdate()->findOrFail($request->producto_id);

                if ($producto->stock < $request->cantidad) {
                    throw new \Exception("Stock insuficiente para el producto '{$producto->nombre}'. Stock actual: {$producto->stock}.");
                }

                // Reduce stock
                $producto->stock -= $request->cantidad;
                $producto->save();

                // Calculate total
                $total = $producto->precio * $request->cantidad;

                // Create sale
                $venta = Venta::create([
                    'producto_id' => $producto->id,
                    'cantidad' => $request->cantidad,
                    'total' => $total,
                ]);

                // Load product relationship for response
                $venta->load('producto');

                return [
                    'venta' => $venta,
                    'producto' => $producto
                ];
            });

            return response()->json([
                'success' => true,
                'message' => 'Venta registrada con éxito.',
                'data' => $resultado
            ], 201);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 400);
        }
    }
}
