<div>
    @auth('conductores')
    @if ($showModalVehiculo)
        <div class="fixed inset-0 bg-gray-500 bg-opacity-75 flex items-center justify-center z-50">
            <div class="bg-white p-6 rounded-lg w-96 shadow-lg transform transition-all duration-300">
                <!-- Encabezado del Modal -->
                <div class="flex justify-between items-center border-b pb-2 mb-4">
                    <h2 class="text-xl font-semibold text-gray-800">
                    Nuevo Vehículo
                    </h2>
                    <button wire:click="closeModalVehiculo" class="text-gray-600 hover:text-red-500 transition-colors">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                    </button>
                </div>

                <form wire:submit.prevent="storeV">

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
                            Guardar
                        </button>
                        <button wire:click="closeModalVehiculo" type="button"
                            class="bg-gray-500 hover:bg-gray-600 text-white py-2 px-4 rounded-md transition-all">
                            Cancelar
                        </button>
                    </div>
                </form>
            </div>
        </div>
    @endif
    @if($showModal)
    <div class="fixed inset-0 bg-gray-500 bg-opacity-75 flex items-center justify-center z-50">
        @php
        $estacionamiento = \App\Models\EstacionamientoModel::find($selectedLocationId);
        @endphp
        <div class="bg-white p-8 rounded-lg shadow-xl max-w-2xl w-full">
            <div class="flex justify-between items-center border-b pb-4 mb-4">
                <h3 class="text-2xl font-semibold text-gray-800">{{ $estacionamiento->nombre }}</h3>
                <button wire:click="closeModal" class="text-gray-600 hover:text-gray-800">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>


            <div class="grid grid-cols-2 gap-4 mb-6">
                <!-- Panel Vehículo -->
                <div class="bg-white p-4 rounded-lg shadow-lg">
                    <h2 class="text-lg font-semibold mb-4">Vehículo</h2>
                    
                    <button wire:click="openModalVehiculo" class="mt-4 bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700 w-full">
                        Registrar placa vehículo
                    </button>
                    <div class=" p-2 font-semibold">Placa</div>
                    <select wire:model="id_vehi" class="w-full p-2 border rounded mb-2">
                        <option value="">Seleccione una placa</option>
                        @foreach ($placas as $placa)
                            <option value="{{ $placa->id_vehi }}">{{ $placa->placa }}</option>
                        @endforeach
                    </select>
                
                    <button wire:click="guardar()"  class="mt-4 bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700 w-full">
                    Registrar entrada</button>
                </div>
                
                
                <!-- Panel Datos del Estacionamiento -->
                <div class="bg-white p-4 rounded-lg shadow-lg">
                   
                    <h2 class="text-lg font-semibold mb-4">Detalles de Parking</h2>
                    <div class="grid grid-cols-2 gap-4">
                        <div class="font-semibold">Automóviles</div>
                        <div class="font-semibold">Colectivos</div>
                        <div class=" bg-gray-100 rounded-lg">
                            <p class="text-gray-700 font-semibold">Capacidad'</p>
                            <p class="text-lg">{{ $estacionamiento->capacidad_automoviles }}</p>
                        </div>
                        <div class=" bg-gray-100 rounded-lg">
                            <p class="text-gray-700 font-semibold">Capacidad</p>
                            <p class="text-lg">{{ $estacionamiento->capacidad_colectivos }}</p>
                        </div>
                        <div class=" bg-gray-100 rounded-lg">
                            <p class="text-gray-700 font-semibold">Espacios Disponibles</p>
                            <p class="text-lg">{{ $estacionamiento->capacidad_automoviles - $estacionamiento->ocupado_automoviles }}</p>
                        </div>
                        <div class=" bg-gray-100 rounded-lg">
                            <p class="text-gray-700 font-semibold">Espacios Disponibles</p>
                            <p class="text-lg">{{ $estacionamiento->capacidad_colectivos - $estacionamiento->ocupado_colectivos }}</p>
                        </div>
                        <div class=" bg-gray-100 rounded-lg">
                            <p class="text-gray-700 font-semibold">Ocupados</p>
                            <p class="text-lg">{{ $estacionamiento->ocupado_automoviles }}</p>
                        </div>
                        <div class=" bg-gray-100 rounded-lg">
                            <p class="text-gray-700 font-semibold">Ocupados</p>
                            <p class="text-lg">{{ $estacionamiento->ocupado_colectivos }}</p>
                        </div>
                        <div class=" bg-gray-100 rounded-lg">
                            <p class="text-gray-700 font-semibold">Tarifa x Hora</p>
                            <p class="text-lg">Bs. {{ $estacionamiento->tarifa_automovil }}</p>
                        </div>
                        <div class=" bg-gray-100 rounded-lg">
                            <p class="text-gray-700 font-semibold">Tarifa x Hora</p>
                            <p class="text-lg">Bs. {{ $estacionamiento->tarifa_colectivo }}</p>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
    @endif
    @endauth


    <style>

        #map {
            width: 100%;
            min-height: 85%;
        }

    </style>
    <div id="map"></div> 
   
    <script>

        document.addEventListener("DOMContentLoaded", function() {
            var map = L.map('map').setView([51.505, -0.09], 13); 

            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                attribution: '&copy; OpenStreetMap contributors'
            }).addTo(map);

            map.on('click', function(e) {
                var lat = e.latlng.lat;
                var lng = e.latlng.lng;
                
                Livewire.emit('setCoordinates', lat, lng);

                document.getElementById('lat').innerText = lat;
                document.getElementById('lng').innerText = lng;
            });
        });

        function initMap() {
            var location = { lat: -19.571613, lng: -65.766780 };
            var map = new google.maps.Map(document.getElementById("map"), {
                center: location,
                zoom: 15,
            });

            var locations = {!! json_encode($estacionamientos->map(function($estacionamiento) {
                return [
                    'lat' => (float) $estacionamiento->latitud,
                    'lng' => (float) $estacionamiento->longitud,
                    'title' => $estacionamiento->nombre,
                    'direccion' => $estacionamiento->direccion,
                    'hora_apertura' => $estacionamiento->hora_apertura,
                    'hora_cierre' => $estacionamiento->hora_cierre,
                    'tarifa_automovil' => $estacionamiento->tarifa_automovil,
                    'tarifa_colectivo' => $estacionamiento->tarifa_colectivo,
                    'id_est' => $estacionamiento->id_est
                ];
            })) !!};

            locations.forEach(function(location) {
                var marker = new google.maps.Marker({
                    position: location,
                    map: map,
                    title: location.title,
                    label:"E",
                    animation: google.maps.Animation.DROP
                });

                var currentTime = new Date();
                var openingTime = new Date();
                var closingTime = new Date();
                
                var [openingHour, openingMinute] = location.hora_apertura.split(':');
                var [closingHour, closingMinute] = location.hora_cierre.split(':');
                
                openingTime.setHours(openingHour, openingMinute);
                closingTime.setHours(closingHour, closingMinute);
                
                var status = (currentTime >= openingTime && currentTime <= closingTime) ? "Abierto" : "Cerrado";
                var statusColor = (status === "Abierto") ? "green" : "red";

                var infowindow = new google.maps.InfoWindow({
                    content: `<strong style="font-size: 16px;">${location.title}</strong>
                    <br><strong>Horario de atención: ${location.hora_apertura} - ${location.hora_cierre}</strong>
                    <br><strong style="color: ${statusColor};">${status}</strong>
                    <br><strong>Dirección: ${location.direccion}</strong>
                    <br><strong>Tarifa de automóviles: Bs. ${location.tarifa_automovil}</strong>
                    <br><strong>Tarifa de colectivos: Bs. ${location.tarifa_colectivo}</strong>
                    <br><br> ${status === "Abierto" ? `<button onclick="reserveParking(${location.id_est})" class="bg-blue-500 rounded-xl w-60 p-2 ml-2 text-white">Reservar</button>` : ''}<br><br>`
                });

                marker.addListener('click', function() {
                    infowindow.open(map, marker);
                });
            });
        }

        function reserveParking(id) {
            @this.set('selectedLocationId', id);
            @this.set('showModal', true);
        }
    </script>

    <script src="https://maps.googleapis.com/maps/api/js?key=AIzaSyDzpYr0EzkEAyemPCbHHf-kXraetEyzZ7s&callback=initMap" async defer></script>
</div>
