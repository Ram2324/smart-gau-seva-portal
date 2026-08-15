<nav x-data="{ open: false }" class="bg-white border-b border-gray-100">
    <!-- Primary Navigation Menu -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
            <div class="flex">
                <!-- Logo -->
                <div class="shrink-0 flex items-center">
                    <a href="{{ route('dashboard') }}">
                        <span class="font-bold text-amber-600 text-lg">🐄 Gau Seva</span>
                    </a>
                </div>

                <!-- Navigation Links -->
                <div class="hidden space-x-4 sm:-my-px sm:ms-6 sm:flex overflow-x-auto">
                    <x-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')">
                        {{ __('Dashboard') }}
                    </x-nav-link>

                    @auth
                        @if (auth()->user()->role === 'citizen')
                            <x-nav-link :href="route('citizen.rescue.create')" :active="request()->routeIs('citizen.rescue.*')">
                                {{ __('Rescue Report') }}
                            </x-nav-link>
                            <x-nav-link :href="route('citizen.adoption.browse')" :active="request()->routeIs('citizen.adoption.*')">
                                {{ __('Adopt') }}
                            </x-nav-link>
                            <x-nav-link :href="route('citizen.donate.create')" :active="request()->routeIs('citizen.donate.*')">
                                {{ __('Donate') }}
                            </x-nav-link>
                            <x-nav-link :href="route('citizen.gaushalas.nearby')" :active="request()->routeIs('citizen.gaushalas.nearby')">
                                {{ __('Nearby Gaushalas') }}
                            </x-nav-link>
                        @elseif (auth()->user()->role === 'gaushala')
                            <x-nav-link :href="route('gaushala.rescue.index')" :active="request()->routeIs('gaushala.rescue.*')">
                                {{ __('Rescue Requests') }}
                            </x-nav-link>
                            <x-nav-link :href="route('gaushala.cows.index')" :active="request()->routeIs('gaushala.cows.*')">
                                {{ __('Cows') }}
                            </x-nav-link>
                            <x-nav-link :href="route('gaushala.adoptions.index')" :active="request()->routeIs('gaushala.adoptions.*')">
                                {{ __('Adoptions') }}
                            </x-nav-link>
                        @elseif (auth()->user()->role === 'vet')
                            <x-nav-link :href="route('vet.assigned-cows')" :active="request()->routeIs('vet.assigned-cows')">
                                {{ __('Assigned Cows') }}
                            </x-nav-link>
                        @elseif (auth()->user()->role === 'volunteer')
                            <x-nav-link :href="route('volunteer.tasks.index')" :active="request()->routeIs('volunteer.tasks.*')">
                                {{ __('Rescue Tasks') }}
                            </x-nav-link>
                        @elseif (auth()->user()->role === 'admin')
                            <x-nav-link :href="route('admin.verifications.index')" :active="request()->routeIs('admin.verifications.*')">
                                  {{ __('Verifications') }}
                            </x-nav-link>
                            <x-nav-link :href="route('admin.users.index')" :active="request()->routeIs('admin.users.*')">
                                {{ __('Users') }}
                            </x-nav-link>
                            <x-nav-link :href="route('admin.gaushalas.index')" :active="request()->routeIs('admin.gaushalas.*')">
                                {{ __('Gaushalas') }}
                            </x-nav-link>
                            <x-nav-link :href="route('admin.rescue-verify.index')" :active="request()->routeIs('admin.rescue-verify.*')">
                                {{ __('Rescues') }}
                            </x-nav-link>
                            <x-nav-link :href="route('admin.donations.index')" :active="request()->routeIs('admin.donations.*')">
                                {{ __('Donations') }}
                            </x-nav-link>
                            <x-nav-link :href="route('admin.feedback.index')" :active="request()->routeIs('admin.feedback.*')">
                                {{ __('Feedback') }}
                            </x-nav-link>
                        @endif

                        <x-nav-link :href="route('feedback.create')" :active="request()->routeIs('feedback.create')">
                            {{ __('Feedback') }}
                        </x-nav-link>
                        <x-nav-link :href="route('faq')" :active="request()->routeIs('faq')">
                            {{ __('FAQ') }}
                        </x-nav-link>
                    @endauth
                </div>
            </div>

            <!-- Settings Dropdown -->
            <div class="hidden sm:flex sm:items-center sm:ms-6">
                <x-dropdown align="right" width="48">
                    <x-slot name="trigger">
                        <button class="flex items-center text-sm font-medium text-gray-500 hover:text-gray-700 focus:outline-none transition">
                            <div>{{ Auth::user()->name }}</div>
                            <div class="ms-1">
                                <svg class="fill-current h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                                </svg>
                            </div>
                        </button>
                    </x-slot>

                    <x-slot name="content">
                        <x-dropdown-link :href="route('profile.edit')">
                            {{ __('Profile') }}
                        </x-dropdown-link>

                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <x-dropdown-link :href="route('logout')"
                                    onclick="event.preventDefault(); this.closest('form').submit();">
                                {{ __('Log Out') }}
                            </x-dropdown-link>
                        </form>
                    </x-slot>
                </x-dropdown>
            </div>

            <!-- Hamburger -->
            <div class="-me-2 flex items-center sm:hidden">
                <button @click="open = ! open" class="inline-flex items-center justify-center p-2 rounded-md text-gray-400 hover:text-gray-500 hover:bg-gray-100 focus:outline-none focus:bg-gray-100 focus:text-gray-500 transition duration-150 ease-in-out">
                    <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                        <path :class="{'hidden': open, 'inline-flex': ! open }" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        <path :class="{'hidden': ! open, 'inline-flex': open }" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L6 6m12 12L6 6" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <!-- Responsive Navigation Menu -->
    <div :class="{'block': open, 'hidden': ! open}" class="hidden sm:hidden">
        <div class="pt-2 pb-3 space-y-1">
            <x-responsive-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')">
                {{ __('Dashboard') }}
            </x-responsive-nav-link>

            @auth
                @if (auth()->user()->role === 'citizen')
                    <x-responsive-nav-link :href="route('citizen.rescue.create')">{{ __('Rescue Report') }}</x-responsive-nav-link>
                    <x-responsive-nav-link :href="route('citizen.adoption.browse')">{{ __('Adopt') }}</x-responsive-nav-link>
                    <x-responsive-nav-link :href="route('citizen.donate.create')">{{ __('Donate') }}</x-responsive-nav-link>
                    <x-responsive-nav-link :href="route('citizen.gaushalas.nearby')">{{ __('Nearby Gaushalas') }}</x-responsive-nav-link>
                @elseif (auth()->user()->role === 'gaushala')
                    <x-responsive-nav-link :href="route('gaushala.rescue.index')">{{ __('Rescue Requests') }}</x-responsive-nav-link>
                    <x-responsive-nav-link :href="route('gaushala.cows.index')">{{ __('Cows') }}</x-responsive-nav-link>
                    <x-responsive-nav-link :href="route('gaushala.adoptions.index')">{{ __('Adoptions') }}</x-responsive-nav-link>
                @elseif (auth()->user()->role === 'vet')
                    <x-responsive-nav-link :href="route('vet.assigned-cows')">{{ __('Assigned Cows') }}</x-responsive-nav-link>
                @elseif (auth()->user()->role === 'volunteer')
                    <x-responsive-nav-link :href="route('volunteer.tasks.index')">{{ __('Rescue Tasks') }}</x-responsive-nav-link>
                @elseif (auth()->user()->role === 'admin')
                    <x-responsive-nav-link :href="route('admin.verifications.index')">{{ __('Verifications') }}</x-responsive-nav-link>
                    <x-responsive-nav-link :href="route('admin.users.index')">{{ __('Users') }}</x-responsive-nav-link>
                    <x-responsive-nav-link :href="route('admin.gaushalas.index')">{{ __('Gaushalas') }}</x-responsive-nav-link>
                    <x-responsive-nav-link :href="route('admin.rescue-verify.index')">{{ __('Rescues') }}</x-responsive-nav-link>
                    <x-responsive-nav-link :href="route('admin.donations.index')">{{ __('Donations') }}</x-responsive-nav-link>
                    <x-responsive-nav-link :href="route('admin.feedback.index')">{{ __('Feedback') }}</x-responsive-nav-link>
                @endif
                <x-responsive-nav-link :href="route('feedback.create')">{{ __('Feedback') }}</x-responsive-nav-link>
                <x-responsive-nav-link :href="route('faq')">{{ __('FAQ') }}</x-responsive-nav-link>
            @endauth
        </div>

        <!-- Responsive Settings Options -->
        <div class="pt-4 pb-1 border-t border-gray-200">
            <div class="px-4">
                <div class="font-medium text-base text-gray-800">{{ Auth::user()->name }}</div>
                <div class="font-medium text-sm text-gray-500">{{ Auth::user()->email }}</div>
            </div>

            <div class="mt-3 space-y-1">
                <x-responsive-nav-link :href="route('profile.edit')">
                    {{ __('Profile') }}
                </x-responsive-nav-link>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <x-responsive-nav-link :href="route('logout')"
                            onclick="event.preventDefault(); this.closest('form').submit();">
                        {{ __('Log Out') }}
                    </x-responsive-nav-link>
                </form>
            </div>
        </div>
    </div>
</nav>