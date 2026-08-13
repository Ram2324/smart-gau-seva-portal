<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Nayi Cow Add Karein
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

                <form method="POST" action="{{ route('gaushala.cows.store') }}" enctype="multipart/form-data">
                    @csrf

                    <div class="mb-4">
                        <label class="block font-medium text-sm text-gray-700 mb-1">Tag Number</label>
                        <input type="text" name="tag_number" class="w-full border-gray-300 rounded-md shadow-sm" placeholder="e.g. COW-001" required value="{{ old('tag_number') }}">
                    </div>

                    <div class="mb-4">
                        <label class="block font-medium text-sm text-gray-700 mb-1">Name (optional)</label>
                        <input type="text" name="name" class="w-full border-gray-300 rounded-md shadow-sm" value="{{ old('name') }}">
                    </div>

                    <div class="grid grid-cols-2 gap-4 mb-4">
                        <div>
                            <label class="block font-medium text-sm text-gray-700 mb-1">Breed</label>
                            <input type="text" name="breed" class="w-full border-gray-300 rounded-md shadow-sm" value="{{ old('breed') }}">
                        </div>
                        <div>
                            <label class="block font-medium text-sm text-gray-700 mb-1">Age (years)</label>
                            <input type="number" name="age" min="0" class="w-full border-gray-300 rounded-md shadow-sm" value="{{ old('age') }}">
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-4 mb-4">
                        <div>
                            <label class="block font-medium text-sm text-gray-700 mb-1">Gender</label>
                            <select name="gender" class="w-full border-gray-300 rounded-md shadow-sm" required>
                                <option value="female">Female</option>
                                <option value="male">Male</option>
                            </select>
                        </div>
                        <div>
                            <label class="block font-medium text-sm text-gray-700 mb-1">Health Status</label>
                            <select name="health_status" class="w-full border-gray-300 rounded-md shadow-sm" required>
                                <option value="healthy">Healthy</option>
                                <option value="sick">Sick</option>
                                <option value="critical">Critical</option>
                                <option value="recovering">Recovering</option>
                            </select>
                        </div>
                    </div>

                    <div class="mb-4">
                        <label class="block font-medium text-sm text-gray-700 mb-1">Photo (optional)</label>
                        <input type="file" name="photo" accept="image/*" class="w-full">
                    </div>

                    <div class="flex gap-3">
                        <button type="submit" class="bg-amber-600 text-white px-6 py-2 rounded-md hover:bg-amber-700">
                            Save Cow
                        </button>
                        <a href="{{ route('gaushala.cows.index') }}" class="bg-gray-200 text-gray-700 px-6 py-2 rounded-md hover:bg-gray-300">
                            Cancel
                        </a>
                    </div>
                </form>

            </div>
        </div>
    </div>
</x-app-layout>