<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Feedback Management 📝
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8">

            @if (session('success'))
                <div class="mb-4 p-4 bg-green-100 text-green-700 rounded">
                    {{ session('success') }}
                </div>
            @endif

            <div class="space-y-4">
                @forelse ($feedbacks as $fb)
                    <div class="bg-white shadow sm:rounded-lg p-5">
                        <div class="flex justify-between items-start mb-2">
                            <div>
                                <h4 class="font-semibold">{{ $fb->subject }}</h4>
                                <p class="text-xs text-gray-500">By {{ $fb->user->name ?? 'Unknown' }} · {{ $fb->created_at->format('d M Y') }}</p>
                            </div>
                            <span class="text-xs px-2 py-1 rounded capitalize
                                {{ $fb->status === 'open' ? 'bg-yellow-100 text-yellow-700' : 'bg-green-100 text-green-700' }}">
                                {{ $fb->status }}
                            </span>
                        </div>
                        <p class="text-sm text-gray-600 mb-2">{{ $fb->message }}</p>
                        @if ($fb->rating)
                            <p class="text-sm text-amber-500">{{ str_repeat('⭐', $fb->rating) }}</p>
                        @endif

                        @if ($fb->status === 'open')
                            <form method="POST" action="{{ route('admin.feedback.resolve', $fb->id) }}" class="mt-2">
                                @csrf
                                @method('PATCH')
                                <button class="text-blue-600 text-xs underline">Mark Resolved</button>
                            </form>
                        @endif
                    </div>
                @empty
                    <p class="text-gray-500">Koi feedback nahi hai abhi tak.</p>
                @endforelse
            </div>

        </div>
    </div>
</x-app-layout>