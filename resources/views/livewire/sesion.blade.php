<div>
    <div class="max-w-md mx-auto mt-10 bg-white p-5 rounded shadow">
        <h2 class="text-center text-xl font-bold mb-4">Iniciar Sesión</h2>
    
        @if ($errors->any())
            <div class="bg-red-500 text-white p-2 rounded mb-4">
                {{ $errors->first() }}
            </div>
        @endif
    
        <form method="POST" action="{{ route('login') }}">
            @csrf
            <div class="mb-4">
                <label for="email" class="block text-gray-700">Correo Electrónico</label>
                <input type="email" name="email" id="email" class="w-full border rounded px-3 py-2"
                       value="{{ old('email', session('login_data.email')) }}" required>
            </div>
        
            <div class="mb-4">
                <label for="contrasena" class="block text-gray-700">Contraseña</label>
                <input type="password" name="contrasena" id="contrasena" class="w-full border rounded px-3 py-2"
                       value="{{ old('contrasena', session('login_data.contrasena')) }}" required>
            </div>
        
            <button type="submit" class="w-full bg-blue-500 text-white py-2 rounded hover:bg-blue-600">
                Iniciar Sesión
            </button>
        </form>
        
        
    
        <div class="mt-4 text-center">
            <button wire:click="openModal" class="text-blue-500 hover:underline">Registrarse como Conductor</button>
        </div>
    </div>
    @if ($showModal)
    <div class="fixed inset-0 bg-gray-500 bg-opacity-75 flex items-center justify-center z-50">
        <div class="bg-white p-6 rounded-lg w-96">
            <div class="flex justify-between items-center">
                <h2 class="text-xl font-semibold">
                    Nuevo Conductor
                </h2>
                <button wire:click="closeModal" class="text-gray-600 hover:text-gray-900">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>

            <form wire:submit.prevent="store">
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

                <div class="mt-4 flex justify-end">
                    <button type="submit" class="w-full bg-green-500 hover:bg-green-700 text-white font-bold py-2 px-4 rounded">
                        Guardar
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

<script>
    Livewire.on('setLoginData', (email, contrasena) => {
        @this.set('email', email);
        @this.set('contrasena', contrasena);
    });
</script>