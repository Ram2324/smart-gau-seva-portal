<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Manage Gaushalas 🏠
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-6xl mx-auto sm:px-6 lg:px-8">

            @if (session('success'))
                <div class="mb-4 p-4 bg-green-100 text-green-700 rounded">
                    {{ session('success') }}
                </div>
            @endif

            <div class="bg-white shadow sm:rounded-lg overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full text-sm text-left">
                        <thead class="bg-gray-100 text-gray-700">
                            <tr>
                                <th class="px-4 py-3">Name</th>
                                <th class="px-4 py-3">Owner</th>
                                <th class="px-4 py-3">City</th>
                                <th class="px-4 py-3">Capacity</th>
                                <th class="px-4 py-3">Verified</th>
                                <th class="px-4 py-3">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($gaushalas as $gaushala)
                                <tr class="border-t">
                                    <td class="px-4 py-3">{{ $gaushala->name }}</td>
                                    <td class="px-4 py-3">{{ $gaushala->user->name ?? '—' }}</td>
                                    <td class="px-4 py-3">{{ $gaushala->city }}</td>
                                    <td class="px-4 py-3">{{ $gaushala->capacity }}</td>
                                    <td class="px-4 py-3">
                                        <span class="text-xs px-2 py-1 rounded
                                            {{ $gaushala->verified ? 'bg-green-100 text-green-700' : 'bg-yellow-100 text-yellow-700' }}">
                                            {{ $gaushala->verified ? 'Verified' : 'Pending' }}
                                        </span>
                                    </td>
                                    <td class="px-4 py-3">
                                        <div class="flex gap-3">
                                            <form method="POST" action="{{ route('admin.gaushalas.toggle-verify', $gaushala->id) }}">
                                                @csrf
                                                @method('PATCH')
                                                <button class="text-blue-600 text-xs underline">
                                                    {{ $gaushala->verified ? 'Unverify' : 'Verify' }}
                                                </button>
                                            </form>
                                            <form method="POST" action="{{ route('admin.gaushalas.destroy', $gaushala->id) }}" onsubmit="return confirm('Pakka delete karna hai?');">
                                                @csrf
                                                @method('DELETE')
                                                <button class="text-red-600 text-xs underline">Delete</button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="px-4 py-6 text-center text-gray-500">Koi gaushala registered nahi hai.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>