<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Donations 💰
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-6xl mx-auto sm:px-6 lg:px-8 space-y-6">

            <div class="bg-white shadow sm:rounded-lg p-5">
                <p class="text-sm text-gray-500">Total Successful Donations</p>
                <p class="text-2xl font-bold text-green-600">₹{{ number_format($totalAmount, 2) }}</p>
            </div>

            <div class="bg-white shadow sm:rounded-lg overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full text-sm text-left">
                        <thead class="bg-gray-100 text-gray-700">
                            <tr>
                                <th class="px-4 py-3">Donor</th>
                                <th class="px-4 py-3">Gaushala</th>
                                <th class="px-4 py-3">Amount</th>
                                <th class="px-4 py-3">Purpose</th>
                                <th class="px-4 py-3">Status</th>
                                <th class="px-4 py-3">Date</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($donations as $donation)
                                <tr class="border-t">
                                    <td class="px-4 py-3">{{ $donation->donor->name ?? '—' }}</td>
                                    <td class="px-4 py-3">{{ $donation->gaushala->name ?? '—' }}</td>
                                    <td class="px-4 py-3">₹{{ number_format($donation->amount, 2) }}</td>
                                    <td class="px-4 py-3 capitalize">{{ $donation->purpose }}</td>
                                    <td class="px-4 py-3">
                                        <span class="text-xs px-2 py-1 rounded capitalize
                                            @class([
                                                'bg-green-100 text-green-700' => $donation->payment_status === 'success',
                                                'bg-yellow-100 text-yellow-700' => $donation->payment_status === 'pending',
                                                'bg-red-100 text-red-700' => $donation->payment_status === 'failed',
                                            ])">
                                            {{ $donation->payment_status }}
                                        </span>
                                    </td>
                                    <td class="px-4 py-3">{{ $donation->created_at->format('d M Y') }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="px-4 py-6 text-center text-gray-500">Koi donation nahi hai abhi tak.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>