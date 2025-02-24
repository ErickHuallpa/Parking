<div>
    <div class="flex">
        <div class="flex-auto w-32">
            <input wire:keydown.enter="getPersonales()" type="search" wire:model="search" class="w-full max-w-md px-4 py-2 text-sm text-black border border-gray-300 rounded-lg bg-gray-200" placeholder="Buscar Personal" />
            <button wire:click="getPersonales()"class="bg-red-500 rounded-xl w-60 p-2 ml-2 text-white">Buscar</button>
            <button wire:click="openModal" class="bg-red-500 rounded-xl w-60 p-2 ml-2 text-white">Nuevo</button>
        </div>
    </div>

    <div class="bg-gray-200 py-10">
        <h2 class="text-6xl font-bold text-center mb-8">PERSONALES</h2>
        <div class="w-full h-1 mx-auto bg-black rounded opacity-70 mb-6"></div>

        <div class="container mx-auto overflow-x-auto">
            <table class="min-w-full bg-white border border-gray-300 rounded-lg">
                <thead class="bg-gray-300">
                    <tr>
                        <th class="text-left px-6 py-3 text-gray-600 font-semibold border-b">Nombre</th>
                        <th class="text-left px-6 py-3 text-gray-600 font-semibold border-b">Apellidos</th>
                        <th class="text-left px-6 py-3 text-gray-600 font-semibold border-b">Email</th>
                        <th class="text-left px-6 py-3 text-gray-600 font-semibold border-b">Contraseña</th>
                        <th class="text-left px-6 py-3 text-gray-600 font-semibold border-b">Estacionamiento</th>
                        <th class="text-left px-6 py-3 text-gray-600 font-semibold border-b">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($personales as $personal)
                    <tr class="border-b hover:bg-gray-100">
                        <td class="px-6 py-4 text-gray-700">{{ $personal->nombre }}</td>
                        <td class="px-6 py-4 text-gray-700">{{ $personal->apellidos }}</td>
                        <td class="px-6 py-4 text-gray-700">{{ $personal->email }}</td>
                        <td class="px-6 py-4 text-gray-700">{{ $personal->contrasena }}</td>
                        <td class="px-6 py-4 text-gray-700">{{ $personal->estacionamiento->nombre }}</td>
                        <td class="px-6 py-4 text-gray-700">
                            <button wire:click="edit({{ $personal->id_per }})" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-1 px-3 rounded">Editar</button>
                            <button wire:click="delete({{ $personal->id_per }})" class="bg-red-500 hover:bg-red-700 text-white font-bold py-1 px-3 rounded ml-2">Borrar</button>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="text-center px-6 py-4 text-gray-500">No hay personales</td>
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
                    {{ $editMode ? 'Editar Personal' : 'Nuevo Personal' }}
                </h2>
                <button wire:click="closeModal" class="text-gray-600 hover:text-gray-900">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>

            <form wire:submit.prevent="{{ $editMode ? 'update' : 'store' }}">

                <div class="relative z-0 w-full mb-5 group">
                    <input wire:model="nombre" type="text" name="floating_nombre" id="floating_nombre" class="block py-2.5 px-0 w-full text-sm text-gray-900 bg-transparent border-0 border-b-2 border-gray-300 appearance-none dark:text-black dark:border-gray-600 dark:focus:border-blue-500 focus:outline-none focus:ring-0 focus:border-blue-600 peer" placeholder=" "  />
                    <label for="floating_nombre" class="peer-focus:font-medium absolute text-sm text-gray-500 dark:text-gray-400 duration-300 transform -translate-y-6 scale-75 top-3 -z-10 origin-[0] peer-focus:start-0 rtl:peer-focus:translate-x-1/4 peer-focus:text-blue-600 peer-focus:dark:text-blue-500 peer-placeholder-shown:scale-100 peer-placeholder-shown:translate-y-0 peer-focus:scale-75 peer-focus:-translate-y-6">Nombre</label>
                    @error('nombre')
                        <span class="text-red-500 text-xs">{{ $message }}</span>
                    @enderror
                </div>

                <div class="relative z-0 w-full mb-5 group">
                    <input wire:model="apellidos" type="text" name="floating_apellidos" id="floating_apellidos" class="block py-2.5 px-0 w-full text-sm text-gray-900 bg-transparent border-0 border-b-2 border-gray-300 appearance-none dark:text-black dark:border-gray-600 dark:focus:border-blue-500 focus:outline-none focus:ring-0 focus:border-blue-600 peer" placeholder=" "  />
                    <label for="floating_apellidos" class="peer-focus:font-medium absolute text-sm text-gray-500 dark:text-gray-400 duration-300 transform -translate-y-6 scale-75 top-3 -z-10 origin-[0] peer-focus:start-0 rtl:peer-focus:translate-x-1/4 peer-focus:text-blue-600 peer-focus:dark:text-blue-500 peer-placeholder-shown:scale-100 peer-placeholder-shown:translate-y-0 peer-focus:scale-75 peer-focus:-translate-y-6">Apellidos</label>
                    @error('apellidos')
                        <span class="text-red-500 text-xs">{{ $message }}</span>
                    @enderror
                </div>
                <div class="relative z-0 w-full mb-5 group">
                    <input wire:model="email" type="email" name="floating_email" id="floating_email" class="block py-2.5 px-0 w-full text-sm text-gray-900 bg-transparent border-0 border-b-2 border-gray-300 appearance-none dark:text-black dark:border-gray-600 dark:focus:border-blue-500 focus:outline-none focus:ring-0 focus:border-blue-600 peer" placeholder=" "  />
                    <label for="floating_email" class="peer-focus:font-medium absolute text-sm text-gray-500 dark:text-gray-400 duration-300 transform -translate-y-6 scale-75 top-3 -z-10 origin-[0] peer-focus:start-0 rtl:peer-focus:translate-x-1/4 peer-focus:text-blue-600 peer-focus:dark:text-blue-500 peer-placeholder-shown:scale-100 peer-placeholder-shown:translate-y-0 peer-focus:scale-75 peer-focus:-translate-y-6">Email</label>
                    @error('email')
                        <span class="text-red-500 text-xs">{{ $message }}</span>
                    @enderror
                </div>

                <div class="relative z-0 w-full mb-5 group">
                    <input wire:model="contrasena" type="password" name="floating_contrasena" id="floating_contrasena" class="block py-2.5 px-0 w-full text-sm text-gray-900 bg-transparent border-0 border-b-2 border-gray-300 appearance-none dark:text-black dark:border-gray-600 dark:focus:border-blue-500 focus:outline-none focus:ring-0 focus:border-blue-600 peer" placeholder=" "  />
                    <label for="floating_contrasena" class="peer-focus:font-medium absolute text-sm text-gray-500 dark:text-gray-400 duration-300 transform -translate-y-6 scale-75 top-3 -z-10 origin-[0] peer-focus:start-0 rtl:peer-focus:translate-x-1/4 peer-focus:text-blue-600 peer-focus:dark:text-blue-500 peer-placeholder-shown:scale-100 peer-placeholder-shown:translate-y-0 peer-focus:scale-75 peer-focus:-translate-y-6">Contraseña</label>
                    @error('contrasena')
                        <span class="text-red-500 text-xs">{{ $message }}</span>
                    @enderror
                </div>
                <div class="relative z-0 w-full mb-5 group">
                    <select wire:model="id_est" id="id_est" name="id_est"
                        class="block py-2.5 px-0 w-full text-sm text-gray-900 bg-transparent border-0 border-b-2 border-gray-300 appearance-none dark:text-black dark:border-gray-600 dark:focus:border-blue-500 focus:outline-none focus:ring-0 focus:border-blue-600 peer" required>
                        <option value="" selected hidden></option>
                        @foreach ($estacionamientos as $item)
                            <option value="{{ $item->id_est }}">{{ $item->nombre }}</option>
                        @endforeach
                    </select>
                    <label for="id_est"
                        class="peer-focus:font-medium absolute text-sm text-gray-500 dark:text-gray-400 duration-300 transform -translate-y-6 scale-75 top-3 -z-10 origin-[0] peer-focus:start-0 rtl:peer-focus:translate-x-1/4 peer-focus:text-blue-600 peer-focus:dark:text-blue-500 peer-placeholder-shown:scale-100 peer-placeholder-shown:translate-y-0 peer-focus:scale-75 peer-focus:-translate-y-6">
                        Categoría
                    </label>
                    @error('id_est')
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
