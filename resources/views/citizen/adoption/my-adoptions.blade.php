<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Meri Adoptions 🐄
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">

            <a href="{{ route('citizen.adoption.browse') }}" class="inline-block mb-4 bg-amber-600 text-white px-4 py-2 rounded-md hover:bg-amber-700">
                + Cow Browse Karein
            </a>

            <div class="bg-white shadow sm:rounded-lg overflow-hidden">
                <table class="w-full text-sm text-left">
                    <thead class="bg-gray-100 text-gray-700">
                        <tr>
                            <th class="px-4 py-3">Cow</th>
                            <th class="px-4 py-3">Gaushala</th>
                            <th class="px-4 py-3">Monthly Amount</th>
                            <th class="px-4 py-3">Status</th>
                            <th class="px-4 py-3">Start Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($adoptions as $adoption)
                            <tr class="border-t">
                                <td class="px-4 py-3">{{ $adoption->cow->name ?? $adoption->cow->tag_number ?? '—' }}</td>
                                <td class="px-4 py-3">{{ $adoption->gaushala->name ?? '—' }}</td>
                                <td class="px-4 py-3">₹{{ number_format($adoption->monthly_amount, 2) }}</td>
                                <td class="px-4 py-3">
                                    <span class="text-xs px-2 py-1 rounded capitalize
                                        @class([
                                            'bg-yellow-100 text-yellow-700' => $adoption->status === 'pending',
                                            'bg-green-100 text-green-700' => $adoption->status === 'approved' || $adoption->status === 'active',
                                            'bg-red-100 text-red-700' => $adoption->status === 'rejected',
                                        ])">
                                        {{ $adoption->status }}
                                    </span>
                                </td>
                                <td class="px-4 py-3">{{ $adoption->start_date ? $adoption->start_date->format('d M Y') : '—' }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-4 py-6 text-center text-gray-500">Koi adoption request nahi ki abhi tak.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

        </div>
    </div>
</x-app-layout>