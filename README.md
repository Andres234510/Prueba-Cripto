# 🚀 CryptoDash: Sistema de Monitoreo de Criptomonedas

Este proyecto es una plataforma web desarrollada para **CryptoInvestment** que permite visualizar el rendimiento de las principales criptomonedas en tiempo real. La solución integra datos externos mediante la API de CoinMarketCap, los persiste en una base de datos MariaDB y los presenta de forma dinámica mediante gráficos interactivos.

## 📋 Análisis de Requisitos

### Requisitos Funcionales (RF)
* **RF1 - Autenticación de Usuarios:** Acceso restringido mediante un sistema de login seguro para los socios de la firma.
* **RF2 - Sincronización Automática:** Comando de consola personalizado para obtener y guardar precios actuales desde una API externa.
* **RF3 - Dashboard Dinámico:** Visualización de precios y variaciones porcentuales (24h) sin necesidad de recargar la página (comportamiento SPA).
* **RF4 - Visualización Gráfica:** Representación visual comparativa de los precios de las criptomonedas mediante gráficos de barras.

### Requisitos No Funcionales (RNF)
* **RNF1 - Persistencia de Datos:** Almacenamiento histórico de precios en MariaDB para futuros análisis de tendencias.
* **RNF2 - Interfaz Adaptable:** Diseño responsive utilizando la estructura nativa de Tailwind CSS.
* **RNF3 - Eficiencia de Consultas:** Actualización asíncrona mediante JavaScript (Fetch API) para reducir la carga en el servidor.

---

## 🛠️ Stack Tecnológico
* **Backend:** Laravel 11 (PHP 8.2+).
* **Frontend:** Tailwind CSS, Blade & JavaScript (Vanilla).
* **Gráficos:** Chart.js.
* **Base de Datos:** MariaDB.
* **Autenticación:** Laravel Breeze.
* **API Externa:** CoinMarketCap API.

---

## 📂 Estructura de la Base de Datos
El sistema utiliza las siguientes tablas principales para la gestión y persistencia de la información:

1. **`cryptocurrencies`**: Almacena la información básica de los activos (Nombre, Símbolo y ID externo de CoinMarketCap).
2. **`price_histories`**: Guarda el registro histórico de cada sincronización, incluyendo precio en USD, volumen de 24h y porcentaje de cambio.
3. **`users`**: Gestión de credenciales para el acceso seguro al dashboard.

---

## ⚙️ Instalación y Configuración

1. **Clonar el repositorio:**
```bash
   git clone [https://github.com/Andres234510/Prueba-Cripto.git](https://github.com/Andres234510/Prueba-Cripto.git)
   cd Prueba-Cripto
```

2. **Instalar dependencias:**

```bash
composer install
npm install && npm run build
```

3. **Configurar entorno:**

* Duplicar el archivo .env.example a .env.

* Configurar las credenciales de MariaDB (DB_DATABASE=tienda_db).

* Agregar la llave correspondiente de la API en CMC_API_KEY.

4. **Ejecutar las migraciones desde cero:**

```bash
php artisan migrate:fresh
```
5. **Sincronizar datos de la API:**

```bash
php artisan crypto:sync
```


## 🌳 Flujo de Trabajo (Git)
Se implementó una metodología de ramificación limpia para garantizar la estabilidad del proyecto:

* main: Rama de producción con el código completamente estable y verificado.
* feature/crypto-api-integration: Rama de desarrollo donde se construyó la lógica de integración de la API y la interfaz reactiva.

## ✒️ Autor
Andrés Felipe Gutiérrez Vera - Tecnologo en Analisis y Desarrollo de Software - Estudiante de Ingeniería de Sistemas - Andres234510