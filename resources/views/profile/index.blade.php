<x-app-layout>
    <div class="flex min-h-screen bg-[#FDFCE8]">
        <!-- Sidebar -->
        <div class="w-64 bg-white border-r border-gray-200 flex-shrink-0">
            <div class="p-6">
                <!-- User Info -->
                <div class="text-center mb-8">
                    <div class="w-20 h-20 bg-orange-500 rounded-full flex items-center justify-center text-white font-bold text-2xl mx-auto mb-4">
                        {{ substr(Auth::user()->name, 0, 1) }}
                    </div>
                    <h3 class="font-semibold text-black">{{ Auth::user()->name }}</h3>
                    <p class="text-sm text-gray-600">{{ Auth::user()->email }}</p>
                </div>

                <!-- Navigation Menu -->
                <nav class="space-y-2">
                    <a href="{{ route('profile.index') }}" 
                        class="{{ request()->routeIs('profile.index') ? 'bg-orange-50 text-orange-600 border-r-2 border-orange-500' : 'text-black hover:bg-gray-50' }} 
                        flex items-center px-4 py-3 text-sm font-medium rounded-lg transition-colors">
                        <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                        </svg>
                        View Profile
                    </a>

                    <a href="{{ route('profile.dashboard') }}" 
                        class="{{ request()->routeIs('profile.dashboard') ? 'bg-orange-50 text-orange-600 border-r-2 border-orange-500' : 'text-black hover:bg-gray-50' }} 
                        flex items-center px-4 py-3 text-sm font-medium rounded-lg transition-colors">
                        <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                        </svg>
                        Dashboard
                    </a>

                    <a href="{{ route('profile.earnings') }}" 
                        class="{{ request()->routeIs('profile.earnings') ? 'bg-orange-50 text-orange-600 border-r-2 border-orange-500' : 'text-black hover:bg-gray-50' }} 
                        flex items-center px-4 py-3 text-sm font-medium rounded-lg transition-colors">
                        <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1"></path>
                        </svg>
                        Earnings
                    </a>

                    <a href="{{ route('profile.messages') }}" 
                        class="{{ request()->routeIs('profile.messages') ? 'bg-orange-50 text-orange-600 border-r-2 border-orange-500' : 'text-black hover:bg-gray-50' }} 
                        flex items-center px-4 py-3 text-sm font-medium rounded-lg transition-colors">
                        <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 8h10M7 12h4m1 8l-4-4H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-1l-4 4z"></path>
                        </svg>
                        Messages
                        <span class="ml-auto bg-orange-500 text-white text-xs rounded-full h-5 w-5 flex items-center justify-center">3</span>
                    </a>

                    <a href="{{ route('profile.settings') }}" 
                        class="{{ request()->routeIs('profile.settings') ? 'bg-orange-50 text-orange-600 border-r-2 border-orange-500' : 'text-black hover:bg-gray-50' }} 
                        flex items-center px-4 py-3 text-sm font-medium rounded-lg transition-colors">
                        <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                        </svg>
                        Settings
                    </a>

                    <div class="border-t border-gray-200 my-4"></div>

                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="w-full flex items-center px-4 py-3 text-sm font-medium text-red-600 hover:bg-red-50 rounded-lg transition-colors">
                            <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path>
                            </svg>
                            Logout
                        </button>
                    </form>
                </nav>
            </div>
        </div>

        <!-- Main Content -->
        <div class="flex-1 p-8 bg-[#FDFCE8]">
            @if(request()->routeIs('profile.index'))
                @include('profile.partials.view-profile')
            @elseif(request()->routeIs('profile.dashboard'))
                @include('profile.partials.dashboard-content')
            @elseif(request()->routeIs('profile.earnings'))
                @include('profile.partials.earnings-content')
            @elseif(request()->routeIs('profile.messages'))
                @include('profile.partials.messages-content')
            @elseif(request()->routeIs('profile.settings'))
                @include('profile.partials.settings-content')
            @endif
        </div>
    </div>
</x-app-layout>