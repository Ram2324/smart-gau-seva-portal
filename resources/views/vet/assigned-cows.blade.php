<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Assigned Cows 🩺
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-6xl mx-auto sm:px-6 lg:px-8">

            <div class="bg-white shadow sm:rounded-lg p-6">
                @if ($cows->isEmpty())
                    <p class="text-gray-500">Abhi koi cow assigned nahi hai aapki gaushala mein.</p>
                @else
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        @foreach ($cows as $cow)
                            <div class="border rounded-lg overflow-hidden">
                                @if ($cow->photo)
                                    <img src="{{ asset('storage/' . $cow->photo) }}" class="w-full h-40 object-cover">
                                @else
                                    <div class="w-full h-40 bg-gray-100 flex items-center justify-center text-gray-400">
                                        No Photo
                                    </div>
                                @endif

                                <div class="p-4">
                                    <div class="flex justify-between items-start mb-1">
                                        <h4 class="font-semibold">{{ $cow->name ?: 'Unnamed' }}</h4>
                                        <span class="text-xs px-2 py-1 rounded capitalize
                                            @class([
                                                'bg-green-100 text-green-700' => $cow->health_status === 'healthy',
                                                'bg-red-100 text-red-700' => $cow->health_status === 'critical',
                                                'bg-yellow-100 text-yellow-700' => $cow->health_status === 'sick',
                                                'bg-blue-100 text-blue-700' => $cow->health_status === 'recovering',
                                            ])">
                                            {{ $cow->health_status }}
                                        </span>
                                    </div>
                                    <p class="text-sm text-gray-500 mb-3">Tag: {{ $cow->tag_number }}</p>

                                    <a href="{{ route('vet.records.index', $cow->id) }}" class="text-blue-600 text-sm underline">
                                        Medical Records Dekhein →
                                    </a>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>

        </div>
    </div>
</x-app-layout>