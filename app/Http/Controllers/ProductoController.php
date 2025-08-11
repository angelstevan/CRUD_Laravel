<?php

namespace App\Http\Controllers;

use App\Models\Producto;

use Illuminate\Http\Request;

class ProductoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // traemos todos los productos de la base de datos
        $productos = Producto::all();

        // retornamos la  vista productos.index con los productos
        return view('productos.index', compact('productos'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('productos.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // validamos que se ingresen el nombre y precio correctamente

        $request->validate([
            "nombre" => 'required',
            "precio" => 'required',
        ]);
        
        // crea el prodcuto con los datos del formulario
        Producto::created($request->all());

        // redireccionamos al index con un mensaje de exito
        return  redirect()->route('productos.index')->with('success','Producto validado');

    }

    /**
     * Display the specified resource.
     */
    public function show(Producto $producto)
    {
        return view('productos.show', compact('producto'));
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Producto $producto)
    {
        $producto->delete();
        
        return redirect()->route('productos.index')->with('success', 'Producto eliminado.');
        // 
    }
}
