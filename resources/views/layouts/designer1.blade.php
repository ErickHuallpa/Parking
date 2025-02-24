<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    @vite('resources/css/app.css')
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" rel="stylesheet">
    @vite('resources/css/app.css')
    @vite('resources/js/app.js')
    <link rel="stylesheet" href="https://rsms.me/inter/inter.css">
    @livewireStyles

    @livewireScripts

    <script src="//cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    
    <x-livewire-alert::scripts />
    <script src="//cdnjs.cloudflare.com/ajax/libs/jquery/3.2.1/jquery.min.js"></script>
    <script src="https://cdn.tailwindcss.com"></script>

</head>

<body style="margin: 0; padding: 0; height: 100vh; display: flex; flex-direction: row;">
    <aside style="width: 200px; background: #333; color: white; padding: 20px; box-sizing: border-box;">
        <h1> MENÚ </h1>
        <nav>
            <ul style="list-style: none; padding: 0;">
                <li><a href="{{route('home')}}" style="color: white; text-decoration: none;">Home</a></li>
                <li><a href="#" style="color: white; text-decoration: none;">Estacionamientos</a></li>
                @auth('web')
                <li><a href="#" style="color: white; text-decoration: none;">Reservas</a></li>
                <li><a href="#" style="color: white; text-decoration: none;">Parking</a></li>
                <li><a href="{{route('conductores.index')}}" style="color: white; text-decoration: none;">Conductores</a></li>
                <li><a href="{{route('personales.index')}}" style="color: white; text-decoration: none;">Personal</a></li>
                <li><a href="{{route('administradores.index')}}" style="color: white; text-decoration: none;">Administradores</a></li>
                @endauth
                @auth('personales')
                <li><a href="{{route('conductores.index')}}" style="color: white; text-decoration: none;">Conductores</a></li>
                <li><a href="#" style="color: white; text-decoration: none;">Reservas</a></li>
                <li><a href="#" style="color: white; text-decoration: none;">Parking</a></li>
                @endauth

            </ul>
        </nav>
    </aside>
    <div style="flex-grow: 1; display: flex; flex-direction: column; position: relative;">
        <header style="background: rgb(255, 73, 73); text-align: center; color: white; font-size: 24px; padding: 10px;">
            PARKING
        </header>
        <div id="map" style="flex-grow: 1;"></div>
        @if (!Auth::guard('web')->check() && !Auth::guard('conductores')->check() && !Auth::guard('personales')->check())
        <a  href="{{ route('login') }}"style="position: absolute; top: 60px; right: 60px; padding: 10px 20px; background-color: #007bff; color: white; border: none; border-radius: 5px; cursor: pointer;">
            Iniciar Sesión
        </a>
        @endif
        @auth('web')
            <form action="{{ route('logout') }}" method="POST" class="inline">
                @csrf
                <button type="submit" style="position: absolute; top: 60px; right: 60px; padding: 10px 20px; background-color: #ff0000; color: white; border: none; border-radius: 5px; cursor: pointer;"
                >Cerrar sesión</button>
            </form>
        @endauth

        @auth('conductores')
        <form action="{{ route('logout') }}" method="POST" class="inline">
            @csrf
            <button type="submit" style="position: absolute; top: 60px; right: 60px; padding: 10px 20px; background-color: #ff0000; color: white; border: none; border-radius: 5px; cursor: pointer;"
            >Cerrar sesión</button>
        </form>
        @endauth

        @auth('personales')
            <form action="{{ route('logout') }}" method="POST" class="inline">
                @csrf
                <button type="submit" style="position: absolute; top: 60px; right: 60px; padding: 10px 20px; background-color: #ff0000; color: white; border: none; border-radius: 5px; cursor: pointer;"
                >Cerrar sesión</button>
            </form>
        @endauth
    
        <!-- Contenedor para el contenido dinámico -->
        <div style="padding: 20px; background: white; ">
            @yield('content')
        </div>
    </div>
    
</body>
</html>