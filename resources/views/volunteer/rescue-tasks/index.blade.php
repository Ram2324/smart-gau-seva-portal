<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Rescue Tasks 🤝
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-6xl mx-auto sm:px-6 lg:px-8 space-y-8">

            @if (session('success'))
                <div class="p-4 bg-green-100 text-green-700 rounded">
                    {{ session('success') }}
                </div>
            @endif

            {{-- Pending Tasks --}}
            <div class="bg-white shadow sm:rounded-lg p-6">
                <h3 class="text-lg font-semibold mb-4">Nearby Pending Requests</h3>

                @if ($pendingTasks->isEmpty())
                    <p class="text-gray-500">Abhi koi pending rescue request nahi hai.</p>
                @else
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        @foreach ($pendingTasks as $task)
                            <div class="border rounded-lg p-4">
                                <div class="flex justify-between items-start mb-2">
                                    <span class="font-semibold capitalize">{{ $task->type }} Cow</span>
                                    <span class="text-xs px-2 py-1 rounded bg-yellow-100 text-yellow-700 capitalize">{{ $task->priority }} priority</span>
                                </div>
                                <p class="text-sm text-gray-600 mb-2">{{ Str::limit($task->description, 80) }}</p>
                                <p class="text-xs text-gray-400 mb-3">📍 {{ $task->address }}</p>

                                @if ($task->photo)
                                    <img src="{{ asset('storage/' . $task->photo) }}" class="w-full h-32 object-cover rounded mb-3">
                                @endif

                                <form method="POST" action="{{ route('volunteer.tasks.accept', $task->id) }}">
                                    @csrf
                                    @method('PATCH')
                                    <button class="bg-amber-600 text-white text-sm px-4 py-1.5 rounded hover:bg-amber-700">
                                        Accept Task
                                    </button>
                                </form>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>

            {{-- My Tasks --}}
            <div class="bg-white shadow sm:rounded-lg p-6">
                <h3 class="text-lg font-semibold mb-4">Meri Tasks</h3>

                @if ($myTasks->isEmpty())
                    <p class="text-gray-500">Abhi koi task accept nahi kiya.</p>
                @else
                    <div class="overflow-x-auto">
                        <table class="w-full text-sm text-left">
                            <thead class="bg-gray-100 text-gray-700">
                                <tr>
                                    <th class="px-4 py-3">Type</th>
                                    <th class="px-4 py-3">Address</th>
                                    <th class="px-4 py-3">Status</th>
                                    <th class="px-4 py-3">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($myTasks as $task)
                                    <tr class="border-t">
                                        <td class="px-4 py-3 capitalize">{{ $task->type }}</td>
                                        <td class="px-4 py-3">{{ Str::limit($task->address, 30) }}</td>
                                        <td class="px-4 py-3 capitalize">{{ str_replace('_', ' ', $task->status) }}</td>
                                        <td class="px-4 py-3">
                                            @if ($task->status === 'accepted')
                                                <form method="POST" action="{{ route('volunteer.tasks.in-progress', $task->id) }}">
                                                    @csrf
                                                    @method('PATCH')
                                                    <button class="text-blue-600 text-xs underline">Mark In Progress</button>
                                                </form>
                                            @elseif ($task->status === 'in_progress')
                                                <form method="POST" action="{{ route('volunteer.tasks.complete', $task->id) }}">
                                                    @csrf
                                                    @method('PATCH')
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