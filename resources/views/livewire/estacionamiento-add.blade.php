
<div class="container" style="display: flex; height: 100vh;">
    <script src="https://maps.googleapis.com/maps/api/js?key=AIzaSyDzpYr0EzkEAyemPCbHHf-kXraetEyzZ7s"></script>
    <style>

        #map {
            width: 100%;
            min-height: 400px;
            border-radius: 10px;
        }

    </style>
    <div class="right" style="flex: 1; display: flex; flex-direction: column; align-items: center; justify-content: flex-start; font-size: 20px; font-family: Arial, sans-serif; padding-top: 20px;">
        <div class="coordinates" style="padding: 20px; border-radius: 8px; text-align: center;">
            <p class="hidden"><strong>Latitud:</strong> <span id="latitud" wire:model.live="latitud">{{ $latitud }}</span></p>
            <p class="hidden"><strong>Longitud:</strong> <span id="longitud" wire:model.live="longitud">{{ $longitud }}</span></p>
            <h2 class="text-xl font-semibold">
                {{ $editMode ? 'Editar Estacionamiento' : 'Nuevo Estacionamiento' }}
            </h2>
        </div>

        <form wire:submit.prevent="{{ $editMode ? 'update' : 'store' }}" style="display: grid; grid-template-columns: repeat(5, 1fr); gap: 10px;">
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
                <input wire:model.live="hora_apertura" type="time" name="floating_hora_apertura" id="floating_hora_apertura" class="block py-2.5 px-0 w-full text-sm text-gray-900 bg-transparent border-0 border-b-2 border-gray-300 appearance-none focus:outline-none focus:ring-0 focus:border-blue-600 peer" placeholder=" " />
                <label for="floating_hora_apertura" class="peer-focus:font-medium absolute text-sm text-gray-500 duration-300 transform -translate-y-6 scale-75 top-3 -z-10 origin-[0] peer-focus:left-0 peer-focus:text-blue-600 peer-placeholder-shown:scale-100 peer-placeholder-shown:translate-y-0 peer-focus:scale-75 peer-focus:-translate-y-6">Hora Apertura</label>
                @error('hora_apertura')
                    <span class="text-red-500 text-xs">{{ $message }}</span>
                @enderror
            </div>

            <div class="relative z-0 w-full mb-5 group">
                <input wire:model.live="hora_cierre" type="time" name="floating_hora_cierre" id="floating_hora_cierre" class="block py-2.5 px-0 w-full text-sm text-gray-900 bg-transparent border-0 border-b-2 border-gray-300 appearance-none focus:outline-none focus:ring-0 focus:border-blue-600 peer" placeholder=" " />
                <label for="floating_hora_cierre" class="peer-focus:font-medium absolute text-sm text-gray-500 duration-300 transform -translate-y-6 scale-75 top-3 -z-10 origin-[0] peer-focus:left-0 peer-focus:text-blue-600 peer-placeholder-shown:scale-100 peer-placeholder-shown:translate-y-0 peer-focus:scale-75 peer-focus:-translate-y-6">Hora Cierre</label>
                @error('hora_cierre')
                    <span class="text-red-500 text-xs">{{ $message }}</span>
                @enderror
            </div>

            <div class="hidden relative z-0 w-full mb-5 group">
                <input wire:model.live="latitud" type="text" name="floating_latitud" id="floating_latitud" class="block py-2.5 px-0 w-full text-sm text-gray-900 bg-transparent border-0 border-b-2 border-gray-300 appearance-none focus:outline-none focus:ring-0 focus:border-blue-600 peer" placeholder=" " />
                <label for="floating_latitud" class="peer-focus:font-medium absolute text-sm text-gray-500 duration-300 transform -translate-y-6 scale-75 top-3 -z-10 origin-[0] peer-focus:left-0 peer-focus:text-blue-600 peer-placeholder-shown:scale-100 peer-placeholder-shown:translate-y-0 peer-focus:scale-75 peer-focus:-translate-y-6">Latitud</label>
                @error('latitud')
                    <span class="text-red-500 text-xs">{{ $message }}</span>
                @enderror
            </div>

            <div class="hidden relative z-0 w-full mb-5 group">
                <input wire:model.live="longitud" type="text" name="floating_longitud" id="floating_longitud" class="block py-2.5 px-0 w-full text-sm text-gray-900 bg-transparent border-0 border-b-2 border-gray-300 appearance-none focus:outline-none focus:ring-0 focus:border-blue-600 peer" placeholder=" " />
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

            

            <div class="mt-4 flex justify-end col-span-5">
                <button type="submit" class="w-full bg-green-500 hover:bg-green-700 text-white font-bold py-2 px-4 rounded">
                    {{ $editMode ? 'Actualizar' : 'Guardar' }}
                </button>
                <a href="{{ route('estacionamientos.index') }}" class="bg-gray-500 text-white py-2 px-4 rounded-md hover:bg-gray-600 ml-2">
                    Cancelar
                </a>
            </div>
        </form>
    </div>

</div>

<script>
    function initMap() {
        const map = new google.maps.Map(document.getElementById("map"), {
            center: { lat: -19.571613, lng: -65.766780 },
            zoom: 15
        });

        let marker;

        map.addListener("click", (event) => {
            let latitud = event.latLng.lat();
            let longitud = event.latLng.lng();

            if (typeof Livewire !== 'undefined' && Livewire.dispatch) {
                @this.call('setCoordinates', latitud, longitud);
            } else {
                console.error("Livewire is not defined or not properly loaded.");
            }

            document.getElementById('latitud').innerText = latitud.toFixed(6);
            document.getElementById('longitud').innerText = longitud.toFixed(6);

            // Update the input values
            document.getElementById('floating_latitud').value = latitud.toFixed(6);
            document.getElementById('floating_longitud').value = longitud.toFixed(6);

            if (marker) {
                marker.setPosition({ lat: latitud, lng: longitud });
            } else {
                marker = new google.maps.Marker({
                    position: { lat: latitud, lng: longitud },
                    map: map
                });
            }
        });
    }
    document.addEventListener("DOMContentLoaded", function () {
        initMap();
    });
</script>
