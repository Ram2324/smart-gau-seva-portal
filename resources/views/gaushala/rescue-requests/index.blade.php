<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Rescue Requests 🚨
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-6xl mx-auto sm:px-6 lg:px-8 space-y-8">

            @if (session('success'))
                <div class="p-4 bg-green-100 text-green-700 rounded">
                    {{ session('success') }}
                </div>
            @endif

            {{-- Pending Requests (jo koi bhi gaushala accept kar sakta hai) --}}
            <div class="bg-white shadow sm:rounded-lg p-6">
                <h3 class="text-lg font-semibold mb-4">Pending Requests (Nayi)</h3>

                @if ($pendingRequests->isEmpty())
                    <p class="text-gray-500">Abhi koi pending request nahi hai.</p>
                @else
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        @foreach ($pendingRequests as $req)
                            <div class="border rounded-lg p-4">
                                <div class="flex justify-between items-start mb-2">
                                    <span class="font-semibold capitalize">{{ $req->type }} Cow</span>
                                    <span class="text-xs px-2 py-1 rounded bg-yellow-100 text-yellow-700 capitalize">{{ $req->priority }} priority</span>
                                </div>
                                <p class="text-sm text-gray-600 mb-2">{{ Str::limit($req->description, 80) }}</p>
                                <p class="text-xs text-gray-400 mb-3">📍 {{ $req->address }}</p>

                                @if ($req->photo)
                                    <img src="{{ asset('storage/' . $req->photo) }}" class="w-full h-32 object-cover rounded mb-3">
                                @endif

                                <div class="flex gap-2">
                                    <form method="POST" action="{{ route('gaushala.rescue.accept', $req->id) }}">
                                        @csrf
                                        @method('PATCH')
                                        <button class="bg-green-600 text-white text-sm px-4 py-1.5 rounded hover:bg-green-700">Accept</button>
                                    </form>
                                    <form method="POST" action="{{ route('gaushala.rescue.reject', $req->id) }}">
                                        @csrf
                                        @method('PATCH')
                                        <button class="bg-red-600 text-white text-sm px-4 py-1.5 rounded hover:bg-red-700">Reject</button>
                                    </form>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>

            {{-- My Accepted Requests --}}
            <div class="bg-white shadow sm:rounded-lg p-6">
                <h3 class="text-lg font-semibold mb-4">Meri Accepted Requests</h3>

                @if ($myRequests->isEmpty())
                    <p class="text-gray-500">Abhi koi request accept nahi ki.</p>
                @else
                    <div class="overflow-x-auto">
                        <table class="w-full text-sm text-left">
                            <thead class="bg-gray-100 text-gray-700">
                                <tr>
                                    <th class="px-4 py-3">Type</th>
                                    <th class="px-4 py-3">Description</th>
                                    <th class="px-4 py-3">Status</th>
                                    <th class="px-4 py-3">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($myRequests as $req)
                                    <tr class="border-t">
                                        <td class="px-4 py-3 capitalize">{{ $req->type }}</td>
                                        <td class="px-4 py-3">{{ Str::limit($req->description, 40) }}</td>
                                        <td class="px-4 py-3 capitalize">{{ str_replace('_', ' ', $req->status) }}</td>
                                        <td class="px-4 py-3">
                                            @if ($req->status === 'accepted')
                                                <form method="POST" action="{{ route('gaushala.rescue.status', $req->id) }}">
                                                    @csrf
                                                    @method('PATCH')
                                                    <input type="hidden" name="status" value="in_progress">
                                                    <button class="text-blue-600 text-xs underline">Mark In Progress</button>
                                                </form>
                                            @elseif ($req->status === 'in_progress')
                                                <form method="POST" action="{{ route('gaushala.rescue.status', $req->id) }}">
                                                    @csrf
                                                    @method('PATCH')
                                                    <input type="hidden" name="status" value="completed">
                                                    <button class="text-green-600 text-xs underline">Mark Completed</button>
                                                </form>
                                            @else
                                                <span class="text-gray-400 text-xs">—</span>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>

        </div>
    </div>
</x-app-layout>