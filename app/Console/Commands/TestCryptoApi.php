<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Services\CoinMarketCapService;
use App\Models\Cryptocurrency;
use App\Models\PriceHistory;

class TestCryptoApi extends Command
{
    protected $signature = 'crypto:sync'; // Lo renombramos a sync (sincronizar)
    protected $description = 'Obtiene precios de la API y los guarda en la base de datos';

    public function handle(CoinMarketCapService $service)
    {
        $this->info('Iniciando sincronización de precios...');

        $data = $service->getLatestPrices(10); // Traemos las 10 principales

        if (isset($data['data'])) {
            foreach ($data['data'] as $cryptoData) {
                // 1. Buscamos la cripto o la creamos si no existe
                $crypto = Cryptocurrency::updateOrCreate(
                    ['cmc_id' => $cryptoData['id']], // Buscamos por el ID de CoinMarketCap
                    [
                        'name' => $cryptoData['name'],
                        'symbol' => $cryptoData['symbol']
                    ]
                );

                // 2. Registramos el precio actual en el historial
                PriceHistory::create([
                    'cryptocurrency_id' => $crypto->id,
                    'price' => $cryptoData['quote']['USD']['price'],
                    'percent_change_24h' => $cryptoData['quote']['USD']['percent_change_24h'],
                    'volume_24h' => $cryptoData['quote']['USD']['volume_24h'],
                ]);
            }

            $this->info('¡Sincronización completada con éxito!');
        } else {
            $this->error('Error al conectar con la API.');
        }
    }
}