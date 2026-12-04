<?php

namespace App\Http\Controllers;

use App\Models\Producto;
use App\Models\MovimientoStock;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class ProductoController extends Controller
{
    public function index()
    {
        $productos = Producto::orderBy('nombre')->get();
        $movimientos = MovimientoStock::with('producto')->latest()->take(15)->get();
        return view('inventario.index', compact('productos', 'movimientos'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nombre' => 'required|string|max:120',
            'categoria' => 'required|string',
            'precio_alquiler' => 'required|numeric|min:0',
            'stock_actual' => 'required|integer|min:0',
            'stock_minimo' => 'required|integer|min:0',
            'unidad' => 'required|string',
        ]);

        Producto::create([
            'codigo' => Str::slug($request->nombre) . '-' . rand(10, 99),
            'nombre' => $request->nombre,
            'categoria' => $request->categoria,
            'precio_alquiler' => $request->precio_alquiler,
            'stock_actual' => $request->stock_actual,
            'stock_minimo' => $request->stock_minimo,
            'unidad' => $request->unidad,
            'foto' => '/assets/silla.webp',
            'descripcion' => $request->descripcion,
        ]);

        return back()->with('success', 'Producto registrado en el catálogo.');
    }

    public function registrarMovimiento(Request $request, $id)
    {
        $request->validate([
            'tipo' => 'required|in:entrada,salida',
            'cantidad' => 'required|integer|min:1',
            'motivo' => 'required|string|max:150',
        ]);

        $producto = Producto::findOrFail($id);

        if ($request->tipo === 'salida' && $producto->stock_actual < $request->cantidad) {
            return back()->withErrors(['stock' => 'Stock insuficiente para realizar esta salida.']);
        }

        if ($request->tipo === 'entrada') {
            $producto->stock_actual += $request->cantidad;
        } else {
            $producto->stock_actual -= $request->cantidad;
        }
        $producto->save();

        MovimientoStock::create([
            'producto_id' => $producto->id,
            'user_id' => Auth::id(),
            'tipo' => $request->tipo,
            'cantidad' => $request->cantidad,
            'motivo' => $request->motivo,
        ]);

        return back()->with('success', 'Movimiento de stock actualizado correctamente.');
    }
}
