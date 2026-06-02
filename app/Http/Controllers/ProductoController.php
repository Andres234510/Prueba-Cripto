<?php

namespace App\Http\Controllers;

use App\Models\Producto; // Importamos nuestro nuevo modelo

class ProductoController extends Controller
{
    public function index()
{
    $productos = Producto::all();
    // Le pasamos los productos a la vista 'productos'
    return view('productos', ['productos' => $productos]);
}
}