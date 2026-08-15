<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Gaushala Ko Donate Karein 🙏
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white p-6 shadow sm:rounded-lg">

                @if ($errors->any())
                    <div class="mb-4 p-4 bg-red-100 text-red-700 rounded">
                        <ul class="list-disc list-inside">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @if ($gaushalas->isEmpty())
                    <p class="text-gray-500">Abhi koi verified gaushala nahi hai donation ke liye.</p>
                @else
                    <form method="POST" action="{{ route('citizen.donate.store') }}">
                        @csrf

                        <div class="mb-4">
                            <label class="block font-medium text-sm text-gray-700 mb-1">Gaushala Choose Karein</label>
                            <select name="gaushala_id" class="w-full border-gray-300 rounded-md shadow-sm" required>
                                <option value="">-- Select Gaushala --</option>
                                @foreach ($gaushalas as $gaushala)
                                    <option value="{{ $gaushala->id }}">{{ $gaushala->name }} — {{ $gaushala->city }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="mb-4">
                            <label class="block font-medium text-sm text-gray-700 mb-1">Amount (₹)</label>
                            <input type="number" name="amount" min="10" step="1" class="w-full border-gray-300 rounded-md shadow-sm" placeholder="e.g. 500" required>
                        </div>

                        <div class="mb-4">
                            <label class="block font-medium text-sm text-gray-700 mb-1">Purpose</label>
                            <select name="purpose" class="w-full border-gray-300 rounded-md shadow-sm" required>
                                <option value="general">General</option>
                                <option value="medical">Medical Care</option>
                                <option value="food">Food / Chaara</option>
                            </select>
                        </div>

                        <div class="mb-4 p-3 bg-amber-50 border border-amber-200 rounded text-sm text-amber-700">
                            💡 Ye ek dummy payment hai (college project demo ke liye) — koi real paisa deduct nahi hoga.
                        </div>

                        <button type="submit" class="bg-amber-600 text-white px-6 py-2 rounded-md hover:bg-amber-700">
                            Donate Now
                        </button>
                    </form>
                @endif

            </div>
        </div>
    </div>
</x-app-layout>