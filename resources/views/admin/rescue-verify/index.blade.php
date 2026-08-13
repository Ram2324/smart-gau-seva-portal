<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            All Rescue Requests 🚨
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-6xl mx-auto sm:px-6 lg:px-8">

            <div class="bg-white shadow sm:rounded-lg overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full text-sm text-left">
                        <thead class="bg-gray-100 text-gray-700">
                            <tr>
                                <th class="px-4 py-3">Type</th>
                                <th class="px-4 py-3">Reported By</th>
                                <th class="px-4 py-3">Volunteer</th>
                                <th class="px-4 py-3">Gaushala</th>
                                <th class="px-4 py-3">Priority</th>
                                <th class="px-4 py-3">Status</th>
                                <th class="px-4 py-3">Date</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($rescueRequests as $req)
                                <tr class="border-t">
                                    <td class="px-4 py-3 capitalize">{{ $req->type }}</td>
                                    <td class="px-4 py-3">{{ $req->reporter->name ?? '—' }}</td>
                                    <td class="px-4 py-3">{{ $req->volunteer->user->name ?? '—' }}</td>
                                    <td class="px-4 py-3">{{ $req->gaushala->name ?? '—' }}</td>
                                    <td class="px-4 py-3 capitalize">{{ $req->priority }}</td>
                                    <td class="px-4 py-3">
                                        <span class="text-xs px-2 py-1 rounded capitalize
                                            @class([
                                                'bg-yellow-100 text-yellow-700' => $req->status === 'pending',
                                                'bg-blue-100 text-blue-700' => $req->status === 'accepted',
                                                'bg-purple-100 text-purple-700' => $req->status === 'in_progress',
                                                'bg-green-100 text-green-700' => $req->status === 'completed',
                                                'bg-red-100 text-red-700' => $req->status === 'rejected',
                                            ])">
                                            {{ str_replace('_', ' ', $req->status) }}
                                        </span>
                                    </td>
                                    <td class="px-4 py-3">{{ $req->created_at->format('d M Y') }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="px-4 py-6 text-center text-gray-500">Koi rescue request nahi hai.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>