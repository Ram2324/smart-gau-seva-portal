<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Adoption Requests 🐄
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8">

            @if (session('success'))
                <div class="mb-4 p-4 bg-green-100 text-green-700 rounded">
                    {{ session('success') }}
                </div>
            @endif

            <div class="bg-white shadow sm:rounded-lg overflow-hidden">
                <table class="w-full text-sm text-left">
                    <thead class="bg-gray-100 text-gray-700">
                        <tr>
                            <th class="px-4 py-3">Cow</th>
                            <th class="px-4 py-3">Requested By</th>
                            <th class="px-4 py-3">Monthly Amount</th>
                            <th class="px-4 py-3">Status</th>
                            <th class="px-4 py-3">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($adoptions as $adoption)
                            <tr class="border-t">
                                <td class="px-4 py-3">{{ $adoption->cow->name ?? $adoption->cow->tag_number ?? '—' }}</td>
                                <td class="px-4 py-3">{{ $adoption->user->name ?? '—' }}</td>
                                <td class="px-4 py-3">₹{{ number_format($adoption->monthly_amount, 2) }}</td>
                                <td class="px-4 py-3">
                                    <span class="text-xs px-2 py-1 rounded capitalize
                                        @class([
                                            'bg-yellow-100 text-yellow-700' => $adoption->status === 'pending',
                                            'bg-green-100 text-green-700' => $adoption->status === 'approved',
                                            'bg-red-100 text-red-700' => $adoption->status === 'rejected',
                                        ])">
                                        {{ $adoption->status }}
                                    </span>
                                </td>
                                <td class="px-4 py-3">
                                    @if ($adoption->status === 'pending')
                                        <div class="flex gap-3">
                                            <form method="POST" action="{{ route('gaushala.adoptions.approve', $adoption->id) }}">
                                                @csrf
                                                @method('PATCH')
                                                <button class="text-green-600 text-xs underline">Approve</button>
                                            </form>
                                            <form method="POST" action="{{ route('gaushala.adoptions.reject', $adoption->id) }}">
                                                @csrf
                                                @method('PATCH')
                                                <button class="text-red-600 text-xs underline">Reject</button>
                                            </form>
                                        </div>
                                    @else
                                        <span class="text-gray-400 text-xs">—</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-4 py-6 text-center text-gray-500">Koi adoption request nahi hai.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

        </div>
    </div>
</x-app-layout>