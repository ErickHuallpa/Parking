<div>
    <div class="bg-white p-4 rounded-lg shadow-lg">
        <h2 class="text-lg font-semibold mb-4">Listado de Parkings</h2>
        <table class="w-full border-collapse border border-gray-300">
            <thead>
                <tr class="bg-gray-200">
                    <th class="border p-2 text-left">Placa</th>
                    <th class="border p-2 text-left">Tipo</th>
                    <th class="border p-2 text-left">Ingreso</th>
                    <th class="border p-2 text-left">Salida</th>
                    <th class="border p-2 text-left">Total a pagar</th>
                    <th class="border p-2 text-left">Estacionamiento</th>
                </tr>
            </thead>
            <tbody>
                @forelse($parkings as $parking)
                        <tr class="border">
                            <td class="border p-2">{{ $parking->vehiculo->placa }}</td>
                            <td class="border p-2">{{ $parking->vehiculo->tipo_vehiculo }}</td>
                            <td class="border p-2">{{ $parking->ingreso }}</td>
                            <td class="border p-2">{{ $parking->salida }}</td>
                            <td class="border p-2">{{ $parking->total_pagar }}</td>
                            <td class="border p-2">{{ $parking->estacionamiento->nombre }}</td>
                        </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center px-6 py-4 text-gray-500">No hay Parkings</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
