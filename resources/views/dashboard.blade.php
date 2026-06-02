<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Panel de Inversión Crypto') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            
            <div class="p-4 sm:p-8 bg-white shadow sm:rounded-lg">
                <h3 class="text-lg font-medium text-gray-900 mb-4">Rendimiento en Tiempo Real</h3>
                <canvas id="cryptoChart" style="max-height: 400px;"></canvas>
            </div>

            <div class="p-4 sm:p-8 bg-white shadow sm:rounded-lg">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead>
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Moneda</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Precio (USD)</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Cambio 24h</th>
                        </tr>
                    </thead>
                    <tbody id="crypto-table-body" class="bg-white divide-y divide-gray-200">
                        </tbody>
                </table>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        let cryptoChart;

        async function updateDashboard() {
            console.log("Iniciando petición a la API..."); // Testigo 1
            
            try {
                const response = await fetch('/api/dashboard');
                const data = await response.json();
                
                console.log("Datos recibidos:", data); // Testigo 2: Veremos si llegan los datos

                const tableBody = document.getElementById('crypto-table-body');
                if (!tableBody) {
                    console.error("ERROR: No se encontró el elemento 'crypto-table-body'");
                    return;
                }

                const labels = [];
                const prices = [];
                tableBody.innerHTML = ''; 

                data.forEach(crypto => {
                    // Ajustamos según la estructura que vimos en MariaDB
                    const latestPrice = crypto.prices[0];
                    const price = latestPrice ? parseFloat(latestPrice.price) : 0;
                    const change = latestPrice ? parseFloat(latestPrice.percent_change_24h) : 0;
                    const color = change >= 0 ? 'text-green-600' : 'text-red-600';

                    tableBody.innerHTML += `
                        <tr>
                            <td class="px-6 py-4 font-bold">${crypto.name}</td>
                            <td class="px-6 py-4">$${price.toLocaleString()}</td>
                            <td class="px-6 py-4 ${color}">${change.toFixed(2)}%</td>
                        </tr>
                    `;

                    labels.push(crypto.symbol);
                    prices.push(price);
                });

                renderChart(labels, prices);

            } catch (error) {
                console.error("Fallo total en el script:", error);
            }
        }

        function renderChart(labels, prices) {
            const canvas = document.getElementById('cryptoChart');
            if (!canvas) {
                console.error("ERROR: No se encontró el canvas 'cryptoChart'");
                return;
            }

            const ctx = canvas.getContext('2d');
            if (cryptoChart) {
                cryptoChart.data.labels = labels;
                cryptoChart.data.datasets[0].data = prices;
                cryptoChart.update();
            } else {
                cryptoChart = new Chart(ctx, {
                    type: 'bar',
                    data: {
                        labels: labels,
                        datasets: [{
                            label: 'Precio USD',
                            data: prices,
                            backgroundColor: '#3b82f6'
                        }]
                    }
                });
            }
        }

        updateDashboard();
        setInterval(updateDashboard, 30000); 
    </script>
    </x-app-layout>