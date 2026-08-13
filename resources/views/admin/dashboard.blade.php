<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Admin Dashboard ⚙️
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-6xl mx-auto sm:px-6 lg:px-8 space-y-8">

            {{-- Stats Grid --}}
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                <div class="bg-white shadow sm:rounded-lg p-5">
                    <p class="text-sm text-gray-500">Total Users</p>
                    <p class="text-2xl font-bold text-amber-600">{{ $stats['total_users'] }}</p>
                </div>
                <div class="bg-white shadow sm:rounded-lg p-5">
                    <p class="text-sm text-gray-500">Total Cows</p>
                    <p class="text-2xl font-bold text-amber-600">{{ $stats['total_cows'] }}</p>
                </div>
                <div class="bg-white shadow sm:rounded-lg p-5">
                    <p class="text-sm text-gray-500">Total Rescues</p>
                    <p class="text-2xl font-bold text-amber-600">{{ $stats['total_rescues'] }}</p>
                </div>
                <div class="bg-white shadow sm:rounded-lg p-5">
                    <p class="text-sm text-gray-500">Pending Rescues</p>
                    <p class="text-2xl font-bold text-red-600">{{ $stats['pending_rescues'] }}</p>
                </div>
                <div class="bg-white shadow sm:rounded-lg p-5">
                    <p class="text-sm text-gray-500">Completed Rescues</p>
                    <p class="text-2xl font-bold text-green-600">{{ $stats['completed_rescues'] }}</p>
                </div>
                <div class="bg-white shadow sm:rounded-lg p-5">
                    <p class="text-sm text-gray-500">Total Donations</p>
                    <p class="text-2xl font-bold text-amber-600">₹{{ number_format($stats['total_donations'], 2) }}</p>
                </div>
                <div class="bg-white shadow sm:rounded-lg p-5">
                    <p class="text-sm text-gray-500">Active Volunteers</p>
                    <p class="text-2xl font-bold text-amber-600">{{ $stats['active_volunteers'] }}</p>
                </div>
                <div class="bg-white shadow sm:rounded-lg p-5">
                    <p class="text-sm text-gray-500">Registered Gaushalas</p>
                    <p class="text-2xl font-bold text-amber-600">{{ $stats['registered_gaushalas'] }}</p>
                </div>
            </div>

            {{-- Quick Links --}}
            <div class="bg-white shadow sm:rounded-lg p-6">
                <h3 class="text-lg font-semibold mb-4">Quick Links</h3>
                <div class="flex flex-wrap gap-3">
                    <a href="{{ route('admin.users.index') }}" class="bg-amber-600 text-white px-4 py-2 rounded-md hover:bg-amber-700 text-sm">
                        Manage Users
                    </a>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>