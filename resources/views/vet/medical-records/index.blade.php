<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ $cow->name ?: $cow->tag_number }} — Medical Records 💉
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8 space-y-8">

            @if (session('success'))
                <div class="p-4 bg-green-100 text-green-700 rounded">
                    {{ session('success') }}
                </div>
            @endif

            {{-- Add New Record Form --}}
            <div class="bg-white shadow sm:rounded-lg p-6">
                <h3 class="text-lg font-semibold mb-4">Naya Record Add Karein</h3>

                @if ($errors->any())
                    <div class="mb-4 p-4 bg-red-100 text-red-700 rounded">
                        <ul class="list-disc list-inside">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form method="POST" action="{{ route('vet.records.store', $cow->id) }}">
                    @csrf

                    <div class="mb-4">
                        <label class="block font-medium text-sm text-gray-700 mb-1">Record Date</label>
                        <input type="date" name="record_date" class="w-full border-gray-300 rounded-md shadow-sm" required value="{{ old('record_date', date('Y-m-d')) }}">
                    </div>

                    <div class="mb-4">
                        <label class="block font-medium text-sm text-gray-700 mb-1">Diagnosis</label>
                        <textarea name="diagnosis" rows="2" class="w-full border-gray-300 rounded-md shadow-sm">{{ old('diagnosis') }}</textarea>
                    </div>

                    <div class="mb-4">
                        <label class="block font-medium text-sm text-gray-700 mb-1">Treatment</label>
                        <textarea name="treatment" rows="2" class="w-full border-gray-300 rounded-md shadow-sm">{{ old('treatment') }}</textarea>
                    </div>

                    <div class="mb-4">
                        <label class="block font-medium text-sm text-gray-700 mb-1">Medicines Given</label>
                        <input type="text" name="medicines_given" class="w-full border-gray-300 rounded-md shadow-sm" value="{{ old('medicines_given') }}">
                    </div>

                    <div class="grid grid-cols-2 gap-4 mb-4">
                        <div>
                            <label class="block font-medium text-sm text-gray-700 mb-1">Vaccination Name (optional)</label>
                            <input type="text" name="vaccination_name" class="w-full border-gray-300 rounded-md shadow-sm" value="{{ old('vaccination_name') }}">
                        </div>
                        <div>
                            <label class="block font-medium text-sm text-gray-700 mb-1">Next Vaccination Date</label>
                            <input type="date" name="next_vaccination_date" class="w-full border-gray-300 rounded-md shadow-sm" value="{{ old('next_vaccination_date') }}">
                        </div>
                    </div>

                    <div class="mb-4">
                        <label class="block font-medium text-sm text-gray-700 mb-1">Notes</label>
                        <textarea name="notes" rows="2" class="w-full border-gray-300 rounded-md shadow-sm">{{ old('notes') }}</textarea>
                    </div>

                    <button type="submit" class="bg-amber-600 text-white px-6 py-2 rounded-md hover:bg-amber-700">
                        Save Record
                    </button>
                </form>
            </div>

            {{-- History Table --}}
            <div class="bg-white shadow sm:rounded-lg p-6">
                <h3 class="text-lg font-semibold mb-4">Health History</h3>

                @if ($records->isEmpty())
                    <p class="text-gray-500">Abhi koi medical record nahi hai.</p>
                @else
                    <div class="space-y-4">
                        @foreach ($records as $record)
                            <div class="border rounded-lg p-4">
                                <div class="flex justify-between items-start mb-2">
                                    <span class="font-medium">{{ \Carbon\Carbon::parse($record->record_date)->format('d M Y') }}</span>
                                    @if ($record->vaccination_name)
                                        <span class="text-xs bg-purple-100 text-purple-700 px-2 py-1 rounded">Vaccination: {{ $record->vaccination_name }}</span>
                                    @endif
                                </div>
                                @if ($record->diagnosis)
                                    <p class="text-sm text-gray-600"><strong>Diagnosis:</strong> {{ $record->diagnosis }}</p>
                                @endif
                                @if ($record->treatment)
                                    <p class="text-sm text-gray-600"><strong>Treatment:</strong> {{ $record->treatment }}</p>
                                @endif
                                @if ($record->medicines_given)
                                    <p class="text-sm text-gray-600"><strong>Medicines:</strong> {{ $record->medicines_given }}</p>
                                @endif
                                @if ($record->next_vaccination_date)
                                    <p class="text-sm text-gray-600"><strong>Next Vaccination:</strong> {{ \Carbon\Carbon::parse($record->next_vaccination_date)->format('d M Y') }}</p>
                                @endif
                                @if ($record->notes)
                                    <p class="text-sm text-gray-500 mt-1 italic">{{ $record->notes }}</p>
                                @endif
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>

        </div>
    </div>
</x-app-layout>