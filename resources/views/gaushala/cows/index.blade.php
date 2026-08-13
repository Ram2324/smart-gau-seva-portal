<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Cow Management 🐄
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-6xl mx-auto sm:px-6 lg:px-8">

            @if (session('success'))
                <div class="mb-4 p-4 bg-green-100 text-green-700 rounded">
                    {{ session('success') }}
                </div>
            @endif

            <a href="{{ route('gaushala.cows.create') }}" class="inline-block mb-4 bg-amber-600 text-white px-4 py-2 rounded-md hover:bg-amber-700">
                + Nayi Cow Add Karein
            </a>

            <div class="bg-white shadow sm:rounded-lg p-6">
                @if ($cows->isEmpty())
                    <p class="text-gray-500">Abhi koi cow add nahi ki. Upar wale button se add karein.</p>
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
                                    <p class="text-sm text-gray-500">Tag: {{ $cow->tag_number }}</p>
                                    <p class="text-sm text-gray-500">{{ $cow->breed ?: '—' }} · {{ $cow->gender }} · {{ $cow->age ?? '?' }} yrs</p>

                                    @if ($cow->adopted)
                                        <span class="inline-block mt-2 text-xs bg-purple-100 text-purple-700 px-2 py-1 rounded">Adopted</span>
                                    @endif

                                    <div class="flex gap-3 mt-3">
                                        <a href="{{ route('gaushala.cows.edit', $cow->id) }}" class="text-blue-600 text-sm underline">Edit</a>
                                        <form method="POST" action="{{ route('gaushala.cows.destroy', $cow->id) }}" onsubmit="return confirm('Pakka delete karna hai?');">
                                            @csrf
                                            @method('DELETE')
                                            <button class="text-red-600 text-sm underline">Delete</button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>

        </div>
    </div>
</x-app-layout>