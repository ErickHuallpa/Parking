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

    <script src="//cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <x-livewire-alert::scripts />
    <script src="//cdnjs.cloudflare.com/ajax/libs/jquery/3.2.1/jquery.min.js"></script>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body style="margin: 0; padding: 0; height: 100vh; display: flex; flex-direction: row;">
    @livewireScripts
    <aside style="width: 200px; background: #333; color: white; padding: 20px; box-sizing: border-box;">
        <h1 class="text-xl font-bold mb-4">MENÚ</h1>
        <nav>
            <ul style="list-style: none; padding: 0;">
                <li class="mb-2">
                    <a href="{{route('home')}}" class="flex items-center text-white no-underline hover:bg-gray-700 p-2 rounded">
                        <i class="fas fa-home mr-2"></i>Home
                    </a>
                </li>
                @auth('conductores')
                <li class="mb-2">
                    <a href="#" class="flex items-center text-white no-underline hover:bg-gray-700 p-2 rounded">
                        <i class="fas fa-user mr-2"></i> {{ Auth::guard('conductores')->user()->email }}
                    </a>
                </li>
                {{-- <p class="text-black font-bold">Bienvenido, {{ Auth::guard('conductores')->user()->email }}</p> --}}
                @endauth
                @auth('web')
                <li class="mb-2">
                    <a href="{{route('estacionamientos.index')}}" class="flex items-center text-white no-underline hover:bg-gray-700 p-2 rounded">
                        <i class="fas fa-parking mr-2"></i>Estacionamientos
                    </a>
                </li>
                <li class="mb-2">
                    <a href="{{route('vehiculos.index')}}" class="flex items-center text-white no-underline hover:bg-gray-700 p-2 rounded">
                        <i class="fas fa-car mr-2"></i>Vehículos
                    </a>
                </li>
                <li class="mb-2">
                    <a href="{{route('parkings.list')}}"" class="flex items-center text-white no-underline hover:bg-gray-700 p-2 rounded">
                        <i class="fas fa-car mr-2"></i>Parking
                    </a>
                </li>
                <li class="mb-2">
                    <a href="{{route('conductores.index')}}" class="flex items-center text-white no-underline hover:bg-gray-700 p-2 rounded">
                        <i class="fas fa-users mr-2"></i>Conductores
                    </a>
                </li>
                <li class="mb-2">
                    <a href="{{route('personales.index')}}" class="flex items-center text-white no-underline hover:bg-gray-700 p-2 rounded">
                        <i class="fas fa-user-tie mr-2"></i>Personal
                    </a>
                </li>
                <li class="mb-2">
                    <a href="{{route('administradores.index')}}" class="flex items-center text-white no-underline hover:bg-gray-700 p-2 rounded">
                        <i class="fas fa-user-shield mr-2"></i>Administradores
                    </a>
                </li>
                @endauth
                @auth('personales')
                <li class="mb-2">
                    <a href="{{route('vehiculos.index')}}" class="flex items-center text-white no-underline hover:bg-gray-700 p-2 rounded">
                        <i class="fas fa-car mr-2"></i>Vehículos
                    </a>
                </li>
                <li class="mb-2">
                    <a href="{{route('conductores.index')}}" class="flex items-center text-white no-underline hover:bg-gray-700 p-2 rounded">
                        <i class="fas fa-users mr-2"></i>Conductores
                    </a>
                </li>
                <li class="mb-2">
                    <a href="#" class="flex items-center text-white no-underline hover:bg-gray-700 p-2 rounded">
                        <i class="fas fa-calendar-alt mr-2"></i>Reservas
                    </a>
                </li>
                <li class="mb-2">
                    <a href="{{ route('parkings.index') }}" class="flex items-center text-white no-underline hover:bg-gray-700 p-2 rounded">
                        <i class="fas fa-car mr-2"></i>Parking
                    </a>
                </li>
                @endauth
            </ul>
        </nav>
    </aside>
    <div style="flex-grow: 1; display: flex; flex-direction: column; position: relative;">
        <header class="bg-red-500 text-white text-2xl font-bold text-center py-4 shadow-lg">
            PARKING
        </header>
        {{-- <header class="bg-red-500 text-white text-2xl font-bold text-center py-4 shadow-lg relative overflow-hidden">
            <div class="absolute inset-0 bg-gradient-to-r from-red-600 to-red-400 opacity-75"></div>
            <h1 class="relative z-10 text-4xl font-extrabold bg-clip-text text-transparent bg-gradient-to-r from-yellow-300 to-yellow-100 animate-pulse">
                PARKING
            </h1>
        </header> --}}
        
        <div id="map" style="flex-grow: 1;"></div>
        @if (!Auth::guard('web')->check() && !Auth::guard('conductores')->check() && !Auth::guard('personales')->check())
        <a href="{{ route('login') }}" class="absolute top-4 right-4 bg-blue-500 text-white px-6 py-2 rounded-lg shadow-md hover:bg-blue-600 transition duration-300">
            Iniciar Sesión
        </a>
        @endif
        @auth('web')
            <form action="{{ route('logout') }}" method="POST" class="inline">
                @csrf
                <button type="submit" class="absolute top-4 right-4 bg-red-500 text-white px-6 py-2 rounded-lg shadow-md hover:bg-red-600 transition duration-300">
                    Cerrar sesión
                </button>
            </form>
        @endauth

        @auth('conductores')
        <form action="{{ route('logout') }}" method="POST" class="inline">
            @csrf
            <button type="submit" class="absolute top-4 right-4 bg-red-500 text-white px-6 py-2 rounded-lg shadow-md hover:bg-red-600 transition duration-300">
                Cerrar sesión
            </button>
        </form>
        @endauth

        @auth('personales')
            <form action="{{ route('logout') }}" method="POST" class="inline">
                @csrf
                <button type="submit" class="absolute top-4 right-4 bg-red-500 text-white px-6 py-2 rounded-lg shadow-md hover:bg-red-600 transition duration-300">
                    Cerrar sesión
                </button>
            </form>
        @endauth
    
        <!-- Contenedor para el contenido dinámico -->
        <div style="padding: 20px; background: white; flex-grow: 3;">
            
            @yield('content')
        </div>
    </div>
</body>
</html>
