<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

class CoinMarketCapService
{
    protected $apiKey;
    protected $baseUrl = 'https://pro-api.coinmarketcap.com/v1/';

    public function __construct()
    {
        // Traemos la clave desde el .env por seguridad
        $this->apiKey = config('services.coinmarketcap.key');
    }

    public function getLatestPrices($limit = 10)
    {
        $response = Http::withHeaders([
            'X-CMC_PRO_API_KEY' => $this->apiKey
        ])->get($this->baseUrl . 'cryptocurrency/listings/latest', [
            'limit' => $limit,
            'convert' => 'USD'
        ]);

        return $response->json();
    }
}