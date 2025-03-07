<div class="bg-gray-200 p-4">
    <h1 class="text-2xl font-semibold text-center">{{ Auth::guard('personales')->user()->estacionamiento->nombre }}</h1>
    <br>
    <div class="max-w-6xl mx-auto">
        <!-- Sección superior -->
        <div class="grid grid-cols-2 gap-4 mb-6">
            <!-- Panel Vehículo -->
            <div class="bg-white p-2 rounded-lg shadow-lg">
                <h2 class="text-lg font-semibold mb-2">Vehículo</h2>
                <div class=" p-2 font-semibold">Buscar Placa</div>
                <input wire:model="searchVehi" wire:keydown.enter="buscarVehiculo" type="text" placeholder="Placa" class="w-full p-2 border rounded mb-4">

                <div class="mb-2">
                    <label class=" p-2 font-semibold">Tipo Vehículo:</label>
                    <div class="flex space-x-2">
                        <button type="button"
                            class="w-40 h-10 rounded font-semibold transition-all duration-200 flex items-center justify-center space-x-2"
                            :class="@js($tipo_vehiculo) === 'automovil' ? 'bg-green-600 text-white' : 'bg-gray-400 text-gray-800'">
                            <i class="fas fa-car"></i>
                            <span>Automóvil</span>
                        </button>
            
                        <button type="button"
                            class="w-40 h-10 rounded font-semibold transition-all duration-200 flex items-center justify-center space-x-2"
                            :class="@js($tipo_vehiculo) === 'colectivo' ? 'bg-green-600 text-white' : 'bg-gray-400 text-gray-800'">
                            <i class="fas fa-truck"></i>
                            <span>Colectivo</span>
                        </button>
                    </div>
                </div>

                <div class=" p-2 font-semibold">Tipo de Pago</div>
                <select wire:model="id_pago" class="w-full p-2 border rounded mb-2">
                    @foreach ($tiposPago as $pago)
                        <option value="{{ $pago->id_pago }}">{{ $pago->nombre }}</option>
                    @endforeach
                </select>
                <button wire:click="guardar()"  class="mt-4 bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700 w-full">
                Registrar entrada</button>
            </div>
            
            
            <!-- Panel Datos del Estacionamiento -->
            <div class="bg-white p-4 rounded-lg shadow-lg">
                <h2 class="text-lg font-semibold mb-4">Datos del Estacionamiento</h2>
                <div class="grid grid-cols-2 gap-4">
                    <div class="font-semibold">Automóviles</div>
                    <div class="font-semibold">Colectivos</div>
                    <div class=" bg-gray-100 rounded-lg">
                        <p class="text-gray-700 font-semibold">Capacidad'</p>
                        <p class="text-lg">{{ Auth::guard('personales')->user()->estacionamiento->capacidad_automoviles }}</p>
                    </div>
                    <div class=" bg-gray-100 rounded-lg">
                        <p class="text-gray-700 font-semibold">Capacidad</p>
                        <p class="text-lg">{{ Auth::guard('personales')->user()->estacionamiento->capacidad_colectivos }}</p>
                    </div>
                    <div class=" bg-gray-100 rounded-lg">
                        <p class="text-gray-700 font-semibold">Espacios Disponibles</p>
                        <p class="text-lg">{{ Auth::guard('personales')->user()->estacionamiento->capacidad_automoviles - Auth::guard('personales')->user()->estacionamiento->ocupado_automoviles }}</p>
                    </div>
                    <div class=" bg-gray-100 rounded-lg">
                        <p class="text-gray-700 font-semibold">Espacios Disponibles</p>
                        <p class="text-lg">{{ Auth::guard('personales')->user()->estacionamiento->capacidad_colectivos - Auth::guard('personales')->user()->estacionamiento->ocupado_colectivos }}</p>
                    </div>
                    <div class=" bg-gray-100 rounded-lg">
                        <p class="text-gray-700 font-semibold">Ocupados</p>
                        <p class="text-lg">{{ Auth::guard('personales')->user()->estacionamiento->ocupado_automoviles }}</p>
                    </div>
                    <div class=" bg-gray-100 rounded-lg">
                        <p class="text-gray-700 font-semibold">Ocupados</p>
                        <p class="text-lg">{{ Auth::guard('personales')->user()->estacionamiento->ocupado_colectivos }}</p>
                    </div>
                    <div class=" bg-gray-100 rounded-lg">
                        <p class="text-gray-700 font-semibold">Tarifa x Hora</p>
                        <p class="text-lg">Bs. {{ Auth::guard('personales')->user()->estacionamiento->tarifa_automovil }}</p>
                    </div>
                    <div class=" bg-gray-100 rounded-lg">
                        <p class="text-gray-700 font-semibold">Tarifa x Hora</p>
                        <p class="text-lg">Bs. {{ Auth::guard('personales')->user()->estacionamiento->tarifa_colectivo }}</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Listado de parkings -->
        <div class="bg-white p-4 rounded-lg shadow-lg">
            <h2 class="text-lg font-semibold mb-4">Listado de Parkings Activos</h2>
            <table class="w-full border-collapse border border-gray-300">
            <thead>
                <tr class="bg-gray-200">
                <th class="border p-2 text-left">Placa</th>
                <th class="border p-2 text-left">Tipo Vehículo</th>
                <th class="border p-2 text-left">Hora de entrada</th>
                <th class="border p-2 text-left">Acciones</th>
                </tr>
            </thead>
            <tbody>
                @forelse($parkings as $parking)
                @if($parking->id_est == Auth::guard('personales')->user()->id_est && is_null($parking->salida))
                    <tr class="border">
                    <td class="border p-2">{{ $parking->vehiculo->placa }}</td>
                    <td class="border p-2">{{ $parking->vehiculo->tipo_vehiculo }}</td>
                    <td class="border p-2">{{ $parking->ingreso ?? 'Reserva' }}</td>
                    <td class="border p-2">
                        @if(is_null($parking->ingreso))
                            <button wire:click="finalizarReserva({{ $parking->id_parking }})" class="bg-yellow-500 hover:bg-yellow-700 text-white font-bold py-1 px-3 rounded ml-2">Finalizar Reserva</button>
                            <button wire:click="cancelarReserva({{ $parking->id_parking }})" class="bg-red-500 hover:bg-yellow-700 text-white font-bold py-1 px-3 rounded ml-2">Cancelar Reserva</button>
                        @else
                            <button wire:click="delete({{ $parking->id_parking }})" class="bg-red-500 hover:bg-red-700 text-white font-bold py-1 px-3 rounded ml-2">Registrar Salida</button>
                        @endif
                    </td>
                    </tr>
                @endif
                @empty
                <tr>
                    <td colspan="5" class="text-center px-6 py-4 text-gray-500">No hay vehículos</td>
                </tr>
                @endforelse
            </tbody>
            </table>
        </div>
    </div>
    <!-- Modal -->
    @if($showModal)
    <div class="fixed inset-0 bg-gray-500 bg-opacity-75 flex items-center justify-center z-50">
        <div class="bg-white p-8 rounded-lg shadow-xl max-w-md w-full">
            <div class="flex justify-between items-center border-b pb-4 mb-4">
                <h3 class="text-2xl font-semibold text-gray-800">Detalles de Parking</h3>
                <button wire:click="closeModal" class="text-gray-600 hover:text-gray-800">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
            
            <div class="space-y-4">
                <div class="flex justify-between">
                    <p class="text-gray-600"><strong>Placa:</strong></p>
                    <p class="text-gray-800 font-medium">{{ $placa }}</p>
                </div>
                <div class="flex justify-between">
                    <p class="text-gray-600"><strong>Tipo de Vehículo:</strong></p>
                    <p class="text-gray-800 font-medium">{{ $tipo_vehiculo }}</p>
                </div>
                <div class="flex justify-between">
                    <p class="text-gray-600"><strong>Hora de Entrada:</strong></p>
                    <p class="text-gray-800 font-medium">{{ $ingreso }}</p>
                </div>
                <div class="flex justify-between">
                    <p class="text-gray-600"><strong>Hora de Salida:</strong></p>
                    <p class="text-gray-800 font-medium">{{ $salida }}</p>
                </div>
                <div class="flex justify-between">
                    <p class="text-gray-600"><strong>Total a Pagar:</strong></p>
                    <p class="text-gray-800 font-medium">Bs. {{ $total_pagar }}</p>
                </div>
            </div>
    
            <div class="mt-6 flex justify-center">
                <button wire:click="closeModal" class="bg-blue-600 text-white px-6 py-2 rounded-lg shadow-md hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-opacity-50">
                    Cerrar
                </button>
            </div>
        </div>
    </div>
    
    @endif

</div>