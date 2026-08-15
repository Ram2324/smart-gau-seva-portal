<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Pending Verifications ✅
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8 space-y-8">

            @if (session('success'))
                <div class="p-4 bg-green-100 text-green-700 rounded">
                    {{ session('success') }}
                </div>
            @endif

            {{-- Gaushalas --}}
            <div class="bg-white shadow sm:rounded-lg p-6">
                <h3 class="text-lg font-semibold mb-4">Pending Gaushalas</h3>
                @if ($gaushalas->isEmpty())
                    <p class="text-gray-500 text-sm">Koi pending gaushala nahi hai.</p>
                @else
                    <div class="space-y-3">
                        @foreach ($gaushalas as $g)
                            <div class="border rounded-lg p-4 flex justify-between items-center">
                                <div>
                                    <p class="font-medium">{{ $g->name }}</p>
                                    <p class="text-xs text-gray-500">Owner: {{ $g->user->name ?? '—' }} · {{ $g->city }} · Reg No: {{ $g->registration_no }}</p>
                                </div>
                                <form method="POST" action="{{ route('admin.verifications.gaushala', $g->id) }}">
                                    @csrf
                                    @method('PATCH')
                                    <button class="bg-green-600 text-white text-sm px-4 py-1.5 rounded hover:bg-green-700">Verify</button>
                                </form>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>

            {{-- Vets --}}
            <div class="bg-white shadow sm:rounded-lg p-6">
                <h3 class="text-lg font-semibold mb-4">Pending Veterinarians</h3>
                @if ($vets->isEmpty())
                    <p class="text-gray-500 text-sm">Koi pending vet nahi hai.</p>
                @else
                    <div class="space-y-3">
                        @foreach ($vets as $v)
                            <div class="border rounded-lg p-4 flex justify-between items-center">
                                <div>
                                    <p class="font-medium">{{ $v->user->name ?? '—' }}</p>
                                    <p class="text-xs text-gray-500">{{ $v->qualification }} · License: {{ $v->license_no }}</p>
                                </div>
                                <form method="POST" action="{{ route('admin.verifications.vet', $v->id) }}">
                                    @csrf
                                    @method('PATCH')
                                    <button class="bg-green-600 text-white text-sm px-4 py-1.5 rounded hover:bg-green-700">Verify</button>
                                </form>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>

            {{-- Volunteers --}}
            <div class="bg-white shadow sm:rounded-lg p-6">
                <h3 class="text-lg font-semibold mb-4">Pending Volunteers</h3>
                @if ($volunteers->isEmpty())
                    <p class="text-gray-500 text-sm">Koi pending volunteer nahi hai.</p>
                @else
                    <div class="space-y-3">
                        @foreach ($volunteers as $vol)
                            <div class="border rounded-lg p-4 flex justify-between items-center">
                                <div>
                                    <p class="font-medium">{{ $vol->user->name ?? '—' }}</p>
                                    <p class="text-xs text-gray-500">Area: {{ $vol->area_covered }}</p>
                                </div>
                                <form method="POST" action="{{ route('admin.verifications.volunteer', $vol->id) }}">
                                    @csrf
                                    @method('PATCH')
                                    <button class="bg-green-600 text-white text-sm px-4 py-1.5 rounded hover:bg-green-700">Verify</button>
                                </form>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>

        </div>
    </div>
</x-app-layout>