<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Producto;

class ProductoController extends Controller
{
    /**
     * Mostrar la lista de productos.
     */
    public function index()
    {
        $productos = Producto::all();
        return view('productos.index', compact('productos'));
    }

    /**
     * Formulario para crear producto. jaja
     */
    public function create()
    {
        return view('productos.create');
    }

    /**
     * Guardar producto nuevo.
     */
    public function store(Request $request)
    {
        Producto::create($request->all());
        return redirect('/productos');
    }

    /**
     * Mostrar un producto (opcional)
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Formulario para editar producto (opcional)
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Actualizar producto (opcional)
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Eliminar producto (opcional)
     */
    public function destroy(string $id)
    {
        //
    }
}
