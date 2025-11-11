<nav x-data="{ open: false }" class="bg-white shadow-sm border-b sticky top-0 z-50">
    <!-- Primary Navigation Menu -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center h-16">
            
            <!-- Left Side - Logo & Main Navigation -->
            <div class="flex items-center space-x-8">
                <!-- Logo -->
                <a href="{{ route('explore') }}" class="flex items-center">
                    <span class="text-xl font-bold text-black">FileForge</span>
                </a>

                <!-- Main Navigation Links -->
                <div class="hidden lg:flex space-x-8">
                    <a href="{{ route('explore') }}" class="{{ request()->routeIs('explore') ? 'text-orange-500 font-semibold' : 'text-black hover:text-orange-500' }}">
                        Explore
                    </a>
                    
                    <a href="{{ route('community') }}" class="{{ request()->routeIs('community') ? 'text-orange-500 font-semibold' : 'text-black hover:text-orange-500' }}">
                        Community
                    </a>
                </div>
            </div>

            <!-- Right Side - Favorites, Cart & Profile -->
            <div class="flex items-center space-x-6">
                
                <!-- Favorites -->
                <a href="#" class="text-black hover:text-orange-500 relative">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path>
                    </svg>
                    <span class="absolute -top-2 -right-2 bg-orange-500 text-white text-xs rounded-full h-5 w-5 flex items-center justify-center">0</span>
                </a>

                <!-- Cart -->
                <a href="#" class="text-black hover:text-orange-500 relative">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4m0 0L7 13m0 0l-2.5 5M7 13l2.5 5m6-5v6a2 2 0 01-2 2H9a2 2 0 01-2-2v-6m8 0V9a2 2 0 00-2-2H9a2 2 0 00-2 2v4.01"></path>
                    </svg>
                    <span class="absolute -top-2 -right-2 bg-orange-500 text-white text-xs rounded-full h-5 w-5 flex items-center justify-center">0</span>
                </a>

                <!-- Profile Link (Direct) -->
                <a href="{{ route('profile.index') }}" class="flex items-center space-x-2 text-black hover:text-orange-500 transition-colors">
                    <div class="w-8 h-8 bg-orange-500 rounded-full flex items-center justify-center text-white font-semibold text-sm">
                        {{ substr(Auth::user()->name, 0, 1) }}
                    </div>
                    <span class="hidden sm:block font-medium">{{ Auth::user()->name }}</span>
                </a>

                <!-- Mobile Menu Button -->
                <div class="lg:hidden">
                    <button @click="open = ! open" class="inline-flex items-center justify-center p-2 rounded-md text-black hover:text-orange-500 hover:bg-gray-100 focus:outline-none transition duration-150 ease-in-out">
                        <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                            <path :class="{'hidden': open, 'inline-flex': ! open }" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                            <path :class="{'hidden': ! open, 'inline-flex': open }" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Mobile Navigation Menu -->
    <div :class="{'block': open, 'hidden': ! open}" class="hidden lg:hidden">
        <div class="pt-2 pb-3 space-y-1 bg-white border-t">
            <x-responsive-nav-link :href="route('explore')" :active="request()->routeIs('explore')">
                {{ __('Explore') }}
            </x-responsive-nav-link>
            <x-responsive-nav-link :href="route('community')" :active="request()->routeIs('community')">
                {{ __('Community') }}
            </x-responsive-nav-link>
            
            <div class="border-t border-gray-200 my-2"></div>
            
            <x-responsive-nav-link href="#">
                {{ __('Favorites') }}
            </x-responsive-nav-link>
            <x-responsive-nav-link href="#">
                {{ __('Cart') }}
            </x-responsive-nav-link>
            <x-responsive-nav-link :href="route('profile.index')">
                {{ __('Profile') }}
            </x-responsive-nav-link>
        </div>
    </div>
</nav>
