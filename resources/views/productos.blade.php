<!DOCTYPE html>
<html lang="es">
<head>
    <title>Lista de Productos</title>
    <style>
        body {
            font-family: sans-serif;
            background-color: #ffe0b6;
            display: flex;
            justify-content: center;
            padding: 50px;
        }

        .card {
            background: #ff6e26;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            width: 300px;
        }

    </style>
</head>
<body>
    <div class="card">
        <h1>Mis Productos en Laravel</h1>
    <ul>
        @foreach ($productos as $p)
            <li>{{ $p->nombre }} - ${{ $p->precio }}</li>
        @endforeach
    </ul>

    </div>
</body>
</html>