<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Producto_NCJ;

class Producto_NCJ_Controller extends Controller
{
    /**
     * Muestra la lista de todos los productos.
     * Recupera datos de la DB y los pasa a la vista.
     */
    public function index()
    {
        $productos = Producto_NCJ::all();  // Obtiene todos los productos
        return view('productos.index', compact('productos'));  // Pasa datos a la vista
    }

    /**
     * Muestra el detalle de un producto específico.
     * Recupera un producto por ID y lo pasa a la vista.
     */
    public function show($id)
    {
        $producto = Producto_NCJ::findOrFail($id);  // Busca por ID, falla si no existe
        return view('productos.show', compact('producto'));  // Pasa datos a la vista
    }
}
