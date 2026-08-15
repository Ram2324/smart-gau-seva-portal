<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Meri Donations 💰
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">

            @if (session('success'))
                <div class="mb-4 p-4 bg-green-100 text-green-700 rounded">
                    {{ session('success') }}
                </div>
            @endif

            <a href="{{ route('citizen.donate.create') }}" class="inline-block mb-4 bg-amber-600 text-white px-4 py-2 rounded-md hover:bg-amber-700">
                + Nayi Donation Karein
            </a>

            <div class="bg-white shadow sm:rounded-lg overflow-hidden">
                <table class="w-full text-sm text-left">
                    <thead class="bg-gray-100 text-gray-700">
                        <tr>
                            <th class="px-4 py-3">Gaushala</th>
                            <th class="px-4 py-3">Amount</th>
                            <th class="px-4 py-3">Purpose</th>
                            <th class="px-4 py-3">Transaction ID</th>
                            <th class="px-4 py-3">Status</th>
                            <th class="px-4 py-3">Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($donations as $donation)
                            <tr class="border-t">
                                <td class="px-4 py-3">{{ $donation->gaushala->name ?? '—' }}</td>
                                <td class="px-4 py-3">₹{{ number_format($donation->amount, 2) }}</td>
                                <td class="px-4 py-3 capitalize">{{ $donation->purpose }}</td>
                                <td class="px-4 py-3 text-xs text-gray-500">{{ $donation->transaction_id }}</td>
                                <td class="px-4 py-3">
                                    <span class="text-xs px-2 py-1 rounded bg-green-100 text-green-700 capitalize">{{ $donation->payment_status }}</span>
                                </td>
                                <td class="px-4 py-3">{{ $donation->created_at->format('d M Y') }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-4 py-6 text-center text-gray-500">Koi donation nahi ki abhi tak.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

        </div>
    </div>
</x-app-layout>