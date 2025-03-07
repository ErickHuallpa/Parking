<div>
    
    <div class="bg-gray-200 py-10">
        <h2 class="text-6xl font-bold text-center mb-8">VEHÍCULOS</h2>
        <div class="w-full h-1 mx-auto bg-black rounded opacity-70 mb-6"></div>
        <div class="flex">
            <div class="flex-auto w-32">
                <input wire:keydown.enter="getVehiculos()" type="search" wire:model="search" class="w-full max-w-md px-4 py-2 text-sm text-black border border-gray-300 rounded-lg bg-gray-200" placeholder="Buscar Placa" />
                <button wire:click="getVehiculos()"class="bg-red-500 rounded-xl w-60 p-2 ml-2 text-white">Buscar</button>
                <button wire:click="openModal" class="bg-red-500 rounded-xl w-60 p-2 ml-2 text-white">Nuevo</button>
            </div>
        </div>

        <div class="container mx-auto overflow-x-auto">
            <table class="min-w-full bg-white border border-gray-300 rounded-lg">
                <thead class="bg-gray-300">
                    <tr>
                        <th class="text-left px-6 py-3 text-gray-600 font-semibold border-b">PLACA</th>
                        <th class="text-left px-6 py-3 text-gray-600 font-semibold border-b">TIPO AUTO</th>
                        <th class="text-left px-6 py-3 text-gray-600 font-semibold border-b">CODUCTOR</th>
                        <th class="text-left px-6 py-3 text-gray-600 font-semibold border-b">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($vehiculos as $vehiculo)
                    <tr class="border-b hover:bg-gray-100">
                        <td class="px-6 py-4 text-gray-700">{{ $vehiculo->placa }}</td>
                        <td class="px-6 py-4 text-gray-700">{{ $vehiculo->tipo_vehiculo }}</td>
                        <td class="px-6 py-4 text-gray-700">
                            {{ $vehiculo->conductor ? $vehiculo->conductor->email : 'Vacio' }}
                        </td>
                        <td class="px-6 py-4 text-gray-700">
                            <button wire:click="edit({{ $vehiculo->id_vehi }})" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-1 px-3 rounded">Editar</button>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="text-center px-6 py-4 text-gray-500">No hay vehículos</td>
                    </tr>
                @endforelse
                </tbody>
            </table>
            <br>
        </div>
        <div class="w-full h-1 mx-auto bg-black rounded opacity-70 mt-6"></div>
    </div>

    <!-- Modal -->
    @if ($showModal)
    <div class="fixed inset-0 bg-gray-500 bg-opacity-75 flex items-center justify-center z-50">
        <div class="bg-white p-6 rounded-lg w-96 shadow-lg transform transition-all duration-300">
            <!-- Encabezado del Modal -->
            <div class="flex justify-between items-center border-b pb-2 mb-4">
                <h2 class="text-xl font-semibold text-gray-800">
                    {{ $editMode ? 'Editar Vehículo' : 'Nuevo Vehículo' }}
                </h2>
                <button wire:click="closeModal" class="text-gray-600 hover:text-red-500 transition-colors">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>

            <form wire:submit.prevent="{{ $editMode ? 'update' : 'store' }}">

                <!-- Campo de Placa -->
                <div class="relative z-0 w-full mb-5 group">
                    <input wire:model="placa" type="text" id="floating_placa"
                        class="block py-2.5 px-0 w-full text-sm text-gray-900 bg-transparent border-0 border-b-2 border-gray-300 
                        appearance-none focus:outline-none focus:ring-0 focus:border-blue-600 peer" placeholder=" " />
                    <label for="floating_placa"
                        class="absolute text-sm text-gray-500 duration-300 transform -translate-y-6 scale-75 top-3 -z-10 
                        peer-placeholder-shown:scale-100 peer-placeholder-shown:translate-y-0 peer-focus:scale-75 
                        peer-focus:-translate-y-6 peer-focus:text-blue-600">
                        Placa
                    </label>
                    @error('placa')
                        <span class="text-red-500 text-xs">{{ $message }}</span>
                    @enderror
                </div>

                <!-- Selección de Tipo de Vehículo -->
                <div class="relative z-0 w-full mb-5 group" x-data="{ tipoSeleccionado: @entangle('tipo_vehiculo') }">
                    <label class="text-sm text-gray-600 font-semibold mb-2 block">Tipo de Vehículo</label>
                    <div class="flex space-x-2">
                        <button type="button" wire:click="$set('tipo_vehiculo', 'automovil')"
                            :class="tipoSeleccionado === 'automovil' ? 'bg-green-600 text-white' : 'bg-gray-400 text-gray-800'"
                            class="w-40 h-10 rounded font-semibold transition-all duration-200 flex items-center justify-center space-x-2"
                            @click="tipoSeleccionado = 'automovil'">
                            <i class="fas fa-car"></i>
                            <span>Automóvil</span>
                        </button>

                        <button type="button" wire:click="$set('tipo_vehiculo', 'colectivo')"
                            :class="tipoSeleccionado === 'colectivo' ? 'bg-green-600 text-white' : 'bg-gray-400 text-gray-800'"
                            class="w-40 h-10 rounded font-semibold transition-all duration-200 flex items-center justify-center space-x-2"
                            @click="tipoSeleccionado = 'colectivo'">
                            <i class="fas fa-truck"></i>
                            <span>Colectivo</span>
                        </button>
                    </div>
                    @error('tipo_vehiculo')
                        <span class="text-red-500 text-xs">{{ $message }}</span>
                    @enderror
                </div>

                <!-- Botones de Acción -->
                <div class="mt-4 flex justify-end space-x-2">
                    <button type="submit"
                        class="w-full bg-green-500 hover:bg-green-700 text-white font-bold py-2 px-4 rounded transition-all">
                        {{ $editMode ? 'Actualizar' : 'Guardar' }}
                    </button>
                    <button wire:click="closeModal" type="button"
                        class="bg-gray-500 hover:bg-gray-600 text-white py-2 px-4 rounded-md transition-all">
                        Cancelar
                    </button>
                </div>
            </form>
        </div>
    </div>
@endif




</div>
