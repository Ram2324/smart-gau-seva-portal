<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Contact Us 📞
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow sm:rounded-lg p-6 space-y-4">

                <div>
                    <h3 class="font-semibold text-sm text-gray-500">Email</h3>
                    <p class="text-gray-800">support@gauseva.org</p>
                </div>

                <div>
                    <h3 class="font-semibold text-sm text-gray-500">Phone</h3>
                    <p class="text-gray-800">+91 98765 43210</p>
                </div>

                <div>
                    <h3 class="font-semibold text-sm text-gray-500">Address</h3>
                    <p class="text-gray-800">Smart Gau Seva Portal HQ, Ahmedabad, Gujarat, India</p>
                </div>

                <div>
                    <h3 class="font-semibold text-sm text-gray-500">Office Hours</h3>
                    <p class="text-gray-800">Monday – Saturday, 9:00 AM – 6:00 PM</p>
                </div>

                <div class="pt-4 border-t">
                    <a href="{{ route('feedback.create') }}" class="text-amber-600 underline text-sm">
                        Ya phir hamein feedback/complaint bhejein →
                    </a>
                </div>

            </div>
        </div>
    </div>
</x-app-layout>