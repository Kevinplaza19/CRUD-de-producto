<?php

namespace App\Http\Controllers\Api;
use App\Http\Controllers\Controller;
use App\Models\Producto;
use Illuminate\Http\Request;

class ProductoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // Consultar todos los productos con su categoría asociada
        return Producto::with('categoria')
            ->orderBy('id', 'desc')
            ->paginate(10);
    }


    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // Validar los datos recibidos
        $validated = $request->validate([
            'categoria_id'   => 'required|integer|exists:categorias,id',
            'nombre'      => 'required|string|max:255',
            'codigo'      => 'required|string|max:100|unique:productos,codigo',
            'precio'      => 'required|numeric|min:0',
            'stock'       => 'required|integer|min:0',
            'activo'      => 'required|boolean',
            'descripcion' => 'nullable|string'
        ]);

        // Crear el nuevo registro
        $productor = Producto::create($validated);

        // Retornar respuesta exitosa
        return response()->json([
            'message' => 'Productor creado exitosamente',
            'data' => $productor
        ], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(Producto $producto)
    {
    return response()->json($producto);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Producto $producto)
    {
        $data = $request->validate([
        'categoria_id' => 'sometimes|required|exists:categorias,id',
        'nombre' => 'sometimes|required|string|max:255|unique:productos,nombre,' . $producto->id,
        'codigo' => 'sometimes|required|string|max:50|unique:productos,codigo,' . $producto->id,
        'precio' => 'sometimes|required|numeric|decimal:2|min:0',
        'stock' => 'sometimes|required|integer|min:0',
        'activo' => 'sometimes|boolean',
        ]);
        $producto->update($data);
        return response()->json($producto);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Producto $producto)
    {
        // Elimina el producto
    $producto->delete();
    return response()->json(null, 204);
    }
}
