<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Nearby Gaushalas 🗺️
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-6xl mx-auto sm:px-6 lg:px-8">

            @if ($gaushalas->isEmpty())
                <p class="text-gray-500">Abhi koi verified gaushala nahi hai.</p>
            @else
                {{-- Map --}}
                <div class="bg-white shadow sm:rounded-lg p-4 mb-6">
                    <div id="map" style="height: 350px; border-radius: 8px;"></div>
                </div>

                {{-- List --}}
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    @foreach ($gaushalas as $gaushala)
                        <div class="bg-white border rounded-lg p-4">
                            <h4 class="font-semibold mb-1">{{ $gaushala->name }}</h4>
                            <p class="text-sm text-gray-500 mb-1">{{ $gaushala->address }}, {{ $gaushala->city }}</p>
                            <p class="text-sm text-gray-500 mb-1">📞 {{ $gaushala->contact_number }}</p>
                            <p class="text-sm text-gray-500">Capacity: {{ $gaushala->capacity }} cows</p>
                        </div>
                    @endforeach
                </div>
            @endif

        </div>
    </div>

    @if (!$gaushalas->isEmpty())
        <link rel="stylesheet" href="https://unpkg.com/leaflet/dist/leaflet.css" />
        <script src="https://unpkg.com/leaflet/dist/leaflet.js"></script>

        <script>
            const map = L.map('map').setView([23.0225, 72.5714], 11);

            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                attribution: '&copy; OpenStreetMap contributors'
            }).addTo(map);

            const gaushalas = @json($gaushalas);

            gaushalas.forEach(g => {
                if (g.latitude && g.longitude) {
                    L.marker([g.latitude, g.longitude])
                        .addTo(map)
                        .bindPopup(`<strong>${g.name}</strong><br>${g.city}`);
                }
            });
        </script>
    @endif
</x-app-layout>