<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Rescue Report Submit Karein 🐄
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white p-6 shadow sm:rounded-lg">

                @if ($errors->any())
                    <div class="mb-4 p-4 bg-red-100 text-red-700 rounded">
                        <ul class="list-disc list-inside">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form method="POST" action="{{ route('citizen.rescue.store') }}" enctype="multipart/form-data">
                    @csrf

                    {{-- Type --}}
                    <div class="mb-4">
                        <label class="block font-medium text-sm text-gray-700 mb-1">Report Type</label>
                        <select name="type" class="w-full border-gray-300 rounded-md shadow-sm" required>
                            <option value="">-- Select Type --</option>
                            <option value="injured">Injured Cow</option>
                            <option value="stray">Stray Cow</option>
                            <option value="lost">Lost Cow</option>
                            <option value="found">Found Cow</option>
                        </select>
                    </div>

                    {{-- Priority --}}
                    <div class="mb-4">
                        <label class="block font-medium text-sm text-gray-700 mb-1">Priority</label>
                        <select name="priority" class="w-full border-gray-300 rounded-md shadow-sm" required>
                            <option value="low">Low</option>
                            <option value="medium" selected>Medium</option>
                            <option value="high">High</option>
                        </select>
                    </div>

                    {{-- Description --}}
                    <div class="mb-4">
                        <label class="block font-medium text-sm text-gray-700 mb-1">Description</label>
                        <textarea name="description" rows="4" class="w-full border-gray-300 rounded-md shadow-sm" placeholder="Gaay ki halat, rang, jagah ka detail likhein..." required>{{ old('description') }}</textarea>
                    </div>

                    {{-- Photo --}}
                    <div class="mb-4">
                        <label class="block font-medium text-sm text-gray-700 mb-1">Photo (optional)</label>
                        <input type="file" name="photo" accept="image/*" class="w-full">
                    </div>

                    {{-- Address --}}
                    <div class="mb-4">
                        <label class="block font-medium text-sm text-gray-700 mb-1">Address</label>
                        <input type="text" name="address" id="address" class="w-full border-gray-300 rounded-md shadow-sm" placeholder="Landmark, area, city..." required>
                    </div>

                    {{-- Map --}}
                    <div class="mb-4">
                        <label class="block font-medium text-sm text-gray-700 mb-1">Location (map par click karke pin lagayein)</label>
                        <div id="map" style="height: 250px; border-radius: 8px;" class="sm:!h-[300px]"></div>
                        <input type="hidden" name="latitude" id="latitude" required>
                        <input type="hidden" name="longitude" id="longitude" required>
                        <p class="text-sm text-gray-500 mt-1">Selected: <span id="coords">Koi location select nahi ki</span></p>
                    </div>

                    <button type="submit" class="bg-amber-600 text-white px-6 py-2 rounded-md hover:bg-amber-700">
                        Submit Report
                    </button>
                </form>

            </div>
        </div>
    </div>

    {{-- Leaflet.js CSS + JS --}}
    <link rel="stylesheet" href="https://unpkg.com/leaflet/dist/leaflet.css" />
    <script src="https://unpkg.com/leaflet/dist/leaflet.js"></script>

    <script>
        // Ahmedabad ke around default center (aap apne city ke coordinates daal sakte ho)
        const map = L.map('map').setView([23.0225, 72.5714], 12);

        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '&copy; OpenStreetMap contributors'
        }).addTo(map);

        let marker;

        map.on('click', function (e) {
            const { lat, lng } = e.latlng;

            if (marker) {
                map.removeLayer(marker);
            }
            marker = L.marker([lat, lng]).addTo(map);

            document.getElementById('latitude').value = lat;
            document.getElementById('longitude').value = lng;
            document.getElementById('coords').innerText = `Lat: ${lat.toFixed(5)}, Lng: ${lng.toFixed(5)}`;
        });
    </script>
</x-app-layout>