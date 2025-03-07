<!-- filepath: /e:/U/Desarrollo de sistemas II/Parking/resources/views/livewire/estacionamientocrud.blade.php -->
<div>
    <div class="flex">
        <div class="flex-auto w-32">
            <input wire:keydown.enter="getEstacionamientos()" type="search" wire:model="search" class="w-full max-w-md px-4 py-2 text-sm text-black border border-gray-300 rounded-lg bg-gray-200" placeholder="Buscar Estacionamiento" />
            <button wire:click="getEstacionamientos()" class="bg-red-500 rounded-xl w-60 p-2 ml-2 text-white">Buscar</button>
            <a href="{{ route('estacionamientos.add') }}" class="bg-red-500 rounded-xl w-60 p-2 ml-2 text-white">Nuevo</a>       </div>
    </div>

    <div class="bg-gray-200 py-10">
        <h2 class="text-6xl font-bold text-center mb-8">ESTACIONAMIENTOS</h2>
        <div class="w-full h-1 mx-auto bg-black rounded opacity-70 mb-6"></div>

        <div class="container mx-auto overflow-x-auto">
            <table class="min-w-full bg-white border border-gray-300 rounded-lg">
                <thead class="bg-gray-300">
                    <tr>
                        <th class="text-left px-6 py-3 text-gray-600 font-semibold border-b">Nombre</th>
                        <th class="text-left px-6 py-3 text-gray-600 font-semibold border-b">Dirección</th>
                        <th class="text-left px-6 py-3 text-gray-600 font-semibold border-b">Hora Apertura</th>
                        <th class="text-left px-6 py-3 text-gray-600 font-semibold border-b">Hora Cierre</th>
                        <th class="text-left px-6 py-3 text-gray-600 font-semibold border-b">Capacidad Automovil</th>
                        <th class="text-left px-6 py-3 text-gray-600 font-semibold border-b">Tarifa Automovil</th>
                        <th class="text-left px-6 py-3 text-gray-600 font-semibold border-b">Capacidad Colectivo</th>
                        <th class="text-left px-6 py-3 text-gray-600 font-semibold border-b">Tarifa Colectivo</th>
                        <th class="text-left px-6 py-3 text-gray-600 font-semibold border-b">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($estacionamientos as $estacionamiento)
                    <tr class="border-b hover:bg-gray-100">
                        <td class="px-6 py-4 text-gray-700">{{ $estacionamiento->nombre }}</td>
                        <td class="px-6 py-4 text-gray-700">{{ $estacionamiento->direccion }}</td>
                        <td class="px-6 py-4 text-gray-700">{{ $estacionamiento->hora_apertura }}</td>
                        <td class="px-6 py-4 text-gray-700">{{ $estacionamiento->hora_cierre }}</td>
                        <td class="px-6 py-4 text-gray-700">{{ $estacionamiento->capacidad_automoviles }}</td>
                        <td class="px-6 py-4 text-gray-700">Bs. {{ $estacionamiento->tarifa_automovil }}</td>
                        <td class="px-6 py-4 text-gray-700">{{ $estacionamiento->capacidad_colectivos }}</td>
                        <td class="px-6 py-4 text-gray-700">Bs. {{ $estacionamiento->tarifa_colectivo }}</td>
                        <th class="text-left px-6 py-3 text-green-600 font-semibold border-b">
                            <a href="{{ route('reporte.estacionamientos.pdf', $estacionamiento->id_est) }}" class="btn btn-primary">Generar PDF</a>
                        </th>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="9" class="text-center px-6 py-4 text-gray-500">No hay Estacionamientos</td>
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
        <div class="bg-white p-6 rounded-lg w-96">
            <div class="flex justify-between items-center">
                <h2 class="text-xl font-semibold">
                    {{ $editMode ? 'Editar Estacionamiento' : 'Nuevo Estacionamiento' }}
                </h2>
                <button wire:click="closeModal" class="text-gray-600 hover:text-gray-900">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>

            <form wire:submit.prevent="{{ $editMode ? 'update' : 'store' }}">
                <div class="relative z-0 w-full mb-5 group">
                    <input wire:model="nombre" type="text" name="floating_nombre" id="floating_nombre" class="block py-2.5 px-0 w-full text-sm text-gray-900 bg-transparent border-0 border-b-2 border-gray-300 appearance-none focus:outline-none focus:ring-0 focus:border-blue-600 peer" placeholder=" " />
                    <label for="floating_nombre" class="peer-focus:font-medium absolute text-sm text-gray-500 duration-300 transform -translate-y-6 scale-75 top-3 -z-10 origin-[0] peer-focus:left-0 peer-focus:text-blue-600 peer-placeholder-shown:scale-100 peer-placeholder-shown:translate-y-0 peer-focus:scale-75 peer-focus:-translate-y-6">Nombre</label>
                    @error('nombre')
                        <span class="text-red-500 text-xs">{{ $message }}</span>
                    @enderror
                </div>

                <div class="relative z-0 w-full mb-5 group">
                    <input wire:model="direccion" type="text" name="floating_direccion" id="floating_direccion" class="block py-2.5 px-0 w-full text-sm text-gray-900 bg-transparent border-0 border-b-2 border-gray-300 appearance-none focus:outline-none focus:ring-0 focus:border-blue-600 peer" placeholder=" " />
                    <label for="floating_direccion" class="peer-focus:font-medium absolute text-sm text-gray-500 duration-300 transform -translate-y-6 scale-75 top-3 -z-10 origin-[0] peer-focus:left-0 peer-focus:text-blue-600 peer-placeholder-shown:scale-100 peer-placeholder-shown:translate-y-0 peer-focus:scale-75 peer-focus:-translate-y-6">Dirección</label>
                    @error('direccion')
                        <span class="text-red-500 text-xs">{{ $message }}</span>
                    @enderror
                </div>

                <div class="relative z-0 w-full mb-5 group">
                    <input wire:model.live="latitud" type="text" name="floating_latitud" id="floating_latitud" class="block py-2.5 px-0 w-full text-sm text-gray-900 bg-transparent border-0 border-b-2 border-gray-300 appearance-none focus:outline-none focus:ring-0 focus:border-blue-600 peer" placeholder=" " />
                    <label for="floating_latitud" class="peer-focus:font-medium absolute text-sm text-gray-500 duration-300 transform -translate-y-6 scale-75 top-3 -z-10 origin-[0] peer-focus:left-0 peer-focus:text-blue-600 peer-placeholder-shown:scale-100 peer-placeholder-shown:translate-y-0 peer-focus:scale-75 peer-focus:-translate-y-6">Latitud</label>
                    @error('latitud')
                        <span class="text-red-500 text-xs">{{ $message }}</span>
                    @enderror
                </div>
    
                <div class="relative z-0 w-full mb-5 group">
                    <input wire:model="longitud" type="text" name="floating_longitud" id="floating_longitud" class="block py-2.5 px-0 w-full text-sm text-gray-900 bg-transparent border-0 border-b-2 border-gray-300 appearance-none focus:outline-none focus:ring-0 focus:border-blue-600 peer" placeholder=" " />
                    <label for="floating_longitud" class="peer-focus:font-medium absolute text-sm text-gray-500 duration-300 transform -translate-y-6 scale-75 top-3 -z-10 origin-[0] peer-focus:left-0 peer-focus:text-blue-600 peer-placeholder-shown:scale-100 peer-placeholder-shown:translate-y-0 peer-focus:scale-75 peer-focus:-translate-y-6">Longitud</label>
                    @error('longitud')
                        <span class="text-red-500 text-xs">{{ $message }}</span>
                    @enderror
                </div>

                <div class="relative z-0 w-full mb-5 group">
                    <input wire:model="capacidad_automoviles" type="number" name="floating_capacidad_automoviles" id="floating_capacidad_automoviles" class="block py-2.5 px-0 w-full text-sm text-gray-900 bg-transparent border-0 border-b-2 border-gray-300 appearance-none focus:outline-none focus:ring-0 focus:border-blue-600 peer" placeholder=" " />
                    <label for="floating_capacidad_automoviles" class="peer-focus:font-medium absolute text-sm text-gray-500 duration-300 transform -translate-y-6 scale-75 top-3 -z-10 origin-[0] peer-focus:left-0 peer-focus:text-blue-600 peer-placeholder-shown:scale-100 peer-placeholder-shown:translate-y-0 peer-focus:scale-75 peer-focus:-translate-y-6">Capacidad Automóviles</label>
                    @error('capacidad_automoviles')
                        <span class="text-red-500 text-xs">{{ $message }}</span>
                    @enderror
                </div>

                <div class="relative z-0 w-full mb-5 group">
                    <input wire:model="tarifa_automovil" type="number" step="0.01" name="floating_tarifa_automovil" id="floating_tarifa_automovil" class="block py-2.5 px-0 w-full text-sm text-gray-900 bg-transparent border-0 border-b-2 border-gray-300 appearance-none focus:outline-none focus:ring-0 focus:border-blue-600 peer" placeholder=" " />
                    <label for="floating_tarifa_automovil" class="peer-focus:font-medium absolute text-sm text-gray-500 duration-300 transform -translate-y-6 scale-75 top-3 -z-10 origin-[0] peer-focus:left-0 peer-focus:text-blue-600 peer-placeholder-shown:scale-100 peer-placeholder-shown:translate-y-0 peer-focus:scale-75 peer-focus:-translate-y-6">Tarifa Automóvil</label>
                    @error('tarifa_automovil')
                        <span class="text-red-500 text-xs">{{ $message }}</span>
                    @enderror
                </div>

                <div class="relative z-0 w-full mb-5 group">
                    <input wire:model="capacidad_colectivos" type="number" name="floating_capacidad_colectivos" id="floating_capacidad_colectivos" class="block py-2.5 px-0 w-full text-sm text-gray-900 bg-transparent border-0 border-b-2 border-gray-300 appearance-none focus:outline-none focus:ring-0 focus:border-blue-600 peer" placeholder=" " />
                    <label for="floating_capacidad_colectivos" class="peer-focus:font-medium absolute text-sm text-gray-500 duration-300 transform -translate-y-6 scale-75 top-3 -z-10 origin-[0] peer-focus:left-0 peer-focus:text-blue-600 peer-placeholder-shown:scale-100 peer-placeholder-shown:translate-y-0 peer-focus:scale-75 peer-focus:-translate-y-6">Capacidad Colectivos</label>
                    @error('capacidad_colectivos')
                        <span class="text-red-500 text-xs">{{ $message }}</span>
                    @enderror
                </div>

                <div class="relative z-0 w-full mb-5 group">
                    <input wire:model="tarifa_colectivo" type="number" step="0.01" name="floating_tarifa_colectivo" id="floating_tarifa_colectivo" class="block py-2.5 px-0 w-full text-sm text-gray-900 bg-transparent border-0 border-b-2 border-gray-300 appearance-none focus:outline-none focus:ring-0 focus:border-blue-600 peer" placeholder=" " />
                    <label for="floating_tarifa_colectivo" class="peer-focus:font-medium absolute text-sm text-gray-500 duration-300 transform -translate-y-6 scale-75 top-3 -z-10 origin-[0] peer-focus:left-0 peer-focus:text-blue-600 peer-placeholder-shown:scale-100 peer-placeholder-shown:translate-y-0 peer-focus:scale-75 peer-focus:-translate-y-6">Tarifa Colectivo</label>
                    @error('tarifa_colectivo')
                        <span class="text-red-500 text-xs">{{ $message }}</span>
                    @enderror
                </div>

                <div class="relative z-0 w-full mb-5 group">
                    <select wire:model="estado" id="estado" name="estado" class="block py-2.5 px-0 w-full text-sm text-gray-900 bg-transparent border-0 border-b-2 border-gray-300 appearance-none focus:outline-none focus:ring-0 focus:border-blue-600 peer">
                        <option value="" selected hidden></option>
                        <option value="activo">Activo</option>
                        <option value="inactivo">Inactivo</option>
                    </select>
                    <label for="estado" class="peer-focus:font-medium absolute text-sm text-gray-500 duration-300 transform -translate-y-6 scale-75 top-3 -z-10 origin-[0] peer-focus:left-0 peer-focus:text-blue-600 peer-placeholder-shown:scale-100 peer-placeholder-shown:translate-y-0 peer-focus:scale-75 peer-focus:-translate-y-6">Estado</label>
                    @error('estado')
                        <span class="text-red-500 text-xs">{{ $message }}</span>
                    @enderror
                </div>

                <div class="mt-4 flex justify-end">
                    <button type="submit" class="w-full bg-green-500 hover:bg-green-700 text-white font-bold py-2 px-4 rounded">
                        {{ $editMode ? 'Actualizar' : 'Guardar' }}
                    </button>
                    <button wire:click="closeModal" type="button" class="bg-gray-500 text-white py-2 px-4 rounded-md hover:bg-gray-600 ml-2">
                        Cancelar
                    </button>
                </div>
            </form>
        </div>
    </div>
    @endif
</div>
