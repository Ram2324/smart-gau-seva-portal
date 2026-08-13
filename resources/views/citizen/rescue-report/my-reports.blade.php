<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Meri Rescue Reports 📋
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">

            @if (session('success'))
                <div class="mb-4 p-4 bg-green-100 text-green-700 rounded">
                    {{ session('success') }}
                </div>
            @endif

            <a href="{{ route('citizen.rescue.create') }}" class="inline-block mb-4 bg-amber-600 text-white px-4 py-2 rounded-md hover:bg-amber-700">
                + Nayi Report Submit Karein
            </a>

            <div class="bg-white shadow sm:rounded-lg overflow-hidden">
                <table class="w-full text-sm text-left">
                    <thead class="bg-gray-100 text-gray-700">
                        <tr>
                            <th class="px-4 py-3">Type</th>
                            <th class="px-4 py-3">Description</th>
                            <th class="px-4 py-3">Priority</th>
                            <th class="px-4 py-3">Status</th>
                            <th class="px-4 py-3">Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($reports as $report)
                            <tr class="border-t">
                                <td class="px-4 py-3 capitalize">{{ $report->type }}</td>
                                <td class="px-4 py-3">{{ Str::limit($report->description, 40) }}</td>
                                <td class="px-4 py-3 capitalize">{{ $report->priority }}</td>
                                <td class="px-4 py-3">
                                    <span class="px-2 py-1 rounded text-xs font-medium
                                        @class([
                                            'bg-yellow-100 text-yellow-700' => $report->status === 'pending',
                                            'bg-blue-100 text-blue-700' => $report->status === 'accepted',
                                            'bg-purple-100 text-purple-700' => $report->status === 'in_progress',
                                            'bg-green-100 text-green-700' => $report->status === 'completed',
                                            'bg-red-100 text-red-700' => $report->status === 'rejected',
                                        ])">
                                        {{ str_replace('_', ' ', $report->status) }}
                                    </span>
                                </td>
                                <td class="px-4 py-3">{{ $report->created_at->format('d M Y') }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-4 py-6 text-center text-gray-500">
                                    Koi report submit nahi ki abhi tak.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

        </div>
    </div>
</x-app-layout>