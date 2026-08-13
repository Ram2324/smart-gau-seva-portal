<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Manage Users 👥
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
                                <th class="px-4 py-3">Email</th>
                                <th class="px-4 py-3">Role</th>
                                <th class="px-4 py-3">Status</th>
                                <th class="px-4 py-3">Joined</th>
                                <th class="px-4 py-3">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($users as $user)
                                <tr class="border-t">
                                    <td class="px-4 py-3">{{ $user->name }}</td>
                                    <td class="px-4 py-3">{{ $user->email }}</td>
                                    <td class="px-4 py-3">
                                        <span class="text-xs px-2 py-1 rounded bg-gray-100 capitalize">{{ $user->role }}</span>
                                    </td>
                                    <td class="px-4 py-3">
                                        <span class="text-xs px-2 py-1 rounded capitalize
                                            {{ $user->status === 'active' ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' }}">
                                            {{ $user->status }}
                                        </span>
                                    </td>
                                    <td class="px-4 py-3">{{ $user->created_at->format('d M Y') }}</td>
                                    <td class="px-4 py-3">
                                        <div class="flex gap-3">
                                            <form method="POST" action="{{ route('admin.users.toggle-status', $user->id) }}">
                                                @csrf
                                                @method('PATCH')
                                                <button class="text-blue-600 text-xs underline">
                                                    {{ $user->status === 'active' ? 'Block' : 'Unblock' }}
                                                </button>
                                            </form>
                                            <form method="POST" action="{{ route('admin.users.destroy', $user->id) }}" onsubmit="return confirm('Pakka delete karna hai?');">
                                                @csrf
                                                @method('DELETE')
                                                <button class="text-red-600 text-xs underline">Delete</button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>