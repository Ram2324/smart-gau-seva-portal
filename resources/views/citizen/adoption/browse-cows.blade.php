<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Cow Adopt Karein 🐄
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-6xl mx-auto sm:px-6 lg:px-8">

            @if (session('success'))
                <div class="mb-4 p-4 bg-green-100 text-green-700 rounded">
                    {{ session('success') }}
                </div>
            @endif

            @if ($cows->isEmpty())
                <p class="text-gray-500">Abhi koi cow adopt ke liye available nahi hai.</p>
            @else
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    @foreach ($cows as $cow)
                        <div class="bg-white border rounded-lg overflow-hidden">
                            @if ($cow->photo)
                                <img src="{{ asset('storage/' . $cow->photo) }}" class="w-full h-40 object-cover">
                            @else
                                <div class="w-full h-40 bg-gray-100 flex items-center justify-center text-gray-400">No Photo</div>
                            @endif

                            <div class="p-4">
                                <h4 class="font-semibold">{{ $cow->name ?: 'Unnamed' }}</h4>
                                <p class="text-sm text-gray-500 mb-1">Tag: {{ $cow->tag_number }}</p>
                                <p class="text-sm text-gray-500 mb-1">{{ $cow->breed ?: '—' }} · {{ $cow->gender }} · {{ $cow->age ?? '?' }} yrs</p>
                                <p class="text-sm text-gray-500 mb-3">Gaushala: {{ $cow->gaushala->name ?? '—' }}</p>

                                <button onclick="document.getElementById('modal-{{ $cow->id }}').classList.remove('hidden')"
                                    class="bg-amber-600 text-white text-sm px-4 py-1.5 rounded hover:bg-amber-700 w-full">
                                    Adopt Karein
                                </button>
                            </div>
                        </div>

                        {{-- Simple Modal --}}
                        <div id="modal-{{ $cow->id }}" class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
                            <div class="bg-white rounded-lg p-6 w-full max-w-sm mx-4">
                                <h3 class="font-semibold mb-4">{{ $cow->name ?: $cow->tag_number }} Ko Adopt Karein</h3>
                                <form method="POST" action="{{ route('citizen.adoption.store', $cow->id) }}">
                                    @csrf
                                    <label class="block text-sm font-medium text-gray-700 mb-1">Monthly Amount (₹)</label>
                                    <input type="number" name="monthly_amount" min="100" class="w-full border-gray-300 rounded-md shadow-sm mb-4" placeholder="e.g. 500" required>
                                    <div class="flex gap-2">
                                        <button type="submit" class="bg-amber-600 text-white px-4 py-2 rounded-md hover:bg-amber-700 flex-1">Submit</button>
                                        <button type="button" onclick="document.getElementById('modal-{{ $cow->id }}').classList.add('hidden')" class="bg-gray-200 text-gray-700 px-4 py-2 rounded-md hover:bg-gray-300 flex-1">Cancel</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif

        </div>
    </div>
</x-app-layout>