<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reporte Estacionamientos</title>
    <style>
        body {
            font-family: Arial, sans-serif;
        }
        .fondo {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-image: url('img/fondo.png'); /* Ruta de la marca de agua */
            background-size: cover;
            background-position: center;
            opacity: 0.2; /* Ajusta la transparencia */
            z-index: -1;
            pointer-events: none; /* Asegura que el fondo no interfiera con el contenido */
        }
        .contenido {
            position: relative;
            z-index: 1;
            background-color: rgba(255, 255, 255, 0.8); /* Fondo semi-transparente */
            padding: 20px;
            width: 80%;
            margin: 0 auto; /* Centrar el contenido */
        }
        .encabezado {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 20px;
        }

        .logo {
            flex: 0 0 auto;
        }

        .logo img {
            width: 80px;
            height: 80px;
            border-radius: 50%; /* Circular */
            object-fit: cover;
        }

        .titulo {
            flex: 1;
            text-align: center;
        }

        .titulo h1 {
            margin: 0;
            font-size: 28px;
            color: #333;
        }

        .titulo h2 {
            margin: 0;
            font-size: 18px;
            color: #666;
        }

        h1 {
            color: #333;
            margin: 0;
            text-align: center;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        th, td {
            border: 1px solid #000;
            padding: 8px;
            text-align: left;
        }
        th {
            background-color: #f2f2f2;
        }

        /* Estilo para impresión */
        @media print {
            .fondo {
                opacity: 0.1; /* Ajusta la transparencia para la impresión */
            }
            body {
                margin: 0;
                padding: 0;
            }
            .contenido {
                width: 100%;
                padding: 10px;
                margin: 0;
            }
            h1 {
                font-size: 24px;
            }
        }
    </style>
</head>
<body>
    <div class="fondo"></div> <!-- Marca de agua -->
    <div class="contenido">
    <div class="encabezado">
        <div class="logo">
            <img src="img/logo.jpeg" alt="Logo de Parking">
        </div>
        <div class="titulo">
            <h1>Reporte Estacionamiento</h1>
            <h2>{{ $estacionamientoNombre }}</h2>
        </div>
    </div>

        <table>
            <thead>
                <tr>
                    <th>Ingreso</th>
                    <th>Salida</th>
                    <th>Total Pagar</th>
                    <th>Placa Vehiculo</th>
                </tr>
            </thead>
            <tbody>
                @foreach($parkings as $parking)
                    <tr>
                        <td>{{ $parking->ingreso }}</td>
                        <td>{{ $parking->salida }}</td>
                        <td>{{ $parking->total_pagar }}</td>
                        <td>{{ $parking->vehiculo->placa }}</td>
                    </tr>
                @endforeach
            </tbody>


        </table>
    </div>
</body>
</html>
