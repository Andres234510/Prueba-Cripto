<?php

namespace App\Http\Controllers;

use App\Models\Cryptocurrency;
use Illuminate\Http\Request;

class CryptoApiController extends Controller
{
    public function getDashboardData()
    {
        // Traemos las monedas con su último precio registrado
        $cryptos = Cryptocurrency::with(['prices' => function($query) {
            $query->latest()->limit(1);
        }])->get();

        // Retornamos la respuesta en JSON para el frontend
        return response()->json($cryptos);
    }
}