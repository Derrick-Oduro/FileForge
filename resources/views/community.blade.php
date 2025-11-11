<x-app-layout>
    <!-- Hero Section -->
    <div class="bg-[#FDFCE8] py-8">
        <div class="bg-white border-b">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
                <div class="text-center">
                    <h1 class="text-4xl font-bold text-black mb-4">FileForge Community</h1>
                    <p class="text-lg text-gray-700 mb-8">Connect, share, and learn with fellow creators</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Community Stats -->
    <div class="bg-[#FDFCE8] py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bg-white rounded-lg p-8 mb-8">
                <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
                    <div class="text-center">
                        <div class="text-3xl font-bold text-orange-500 mb-2">0</div>
                        <div class="text-sm text-gray-600">Active Members</div>
                    </div>
                    <div class="text-center">
                        <div class="text-3xl font-bold text-orange-500 mb-2">0</div>
                        <div class="text-sm text-gray-600">Files Shared</div>
                    </div>
                    <div class="text-center">
                        <div class="text-3xl font-bold text-orange-500 mb-2">0</div>
                        <div class="text-sm text-gray-600">Forum Posts</div>
                    </div>
                    <div class="text-center">
                        <div class="text-3xl font-bold text-orange-500 mb-2">0</div>
                        <div class="text-sm text-gray-600">Downloads</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Content -->
    <div class="bg-[#FDFCE8] pb-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                
                <!-- Main Content -->
                <div class="lg:col-span-2 space-y-8">
                    
                    <!-- Recent Discussions -->
                    <div class="bg-white rounded-lg border border-gray-200 p-6">
                        <h2 class="text-xl font-semibold text-black mb-6">Recent Discussions</h2>
                        
                        <div class="space-y-4">
                            <div class="text-center py-12 text-gray-500">
                                <svg class="w-16 h-16 mx-auto mb-4 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"></path>
                                </svg>
                                <h3 class="text-lg font-medium text-gray-700 mb-2">No discussions yet</h3>
                                <p class="text-gray-500 mb-4">Be the first to start a conversation</p>
                                <button class="bg-orange-500 hover:bg-orange-600 text-white px-4 py-2 rounded-lg font-medium transition-colors">
                                    Start Discussion
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- Featured Creators -->
                    <div class="bg-white rounded-lg border border-gray-200 p-6">
                        <h2 class="text-xl font-semibold text-black mb-6">Featured Creators</h2>
                        
                        <div class="text-center py-12 text-gray-500">
                            <svg class="w-16 h-16 mx-auto mb-4 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
                            </svg>
                            <p>Featured creators coming soon</p>
                        </div>
                    </div>

                    <!-- Community Guidelines -->
                    <div class="bg-white rounded-lg border border-gray-200 p-6">
                        <h2 class="text-xl font-semibold text-black mb-6">Community Guidelines</h2>
                        
                        <div class="space-y-4 text-gray-700">
                            <div class="flex items-start">
                                <div class="w-6 h-6 bg-orange-100 rounded-full flex items-center justify-center mr-3 mt-0.5">
                                    <span class="text-orange-600 text-sm font-semibold">1</span>
                                </div>
                                <div>
                                    <h3 class="font-medium text-black">Be Respectful</h3>
                                    <p class="text-sm">Treat all community members with respect and kindness</p>
                                </div>
                            </div>
                            
                            <div class="flex items-start">
                                <div class="w-6 h-6 bg-orange-100 rounded-full flex items-center justify-center mr-3 mt-0.5">
                                    <span class="text-orange-600 text-sm font-semibold">2</span>
                                </div>
                                <div>
                                    <h3 class="font-medium text-black">Share Quality Content</h3>
                                    <p class="text-sm">Only upload original, high-quality digital resources</p>
                                </div>
                            </div>
                            
                            <div class="flex items-start">
                                <div class="w-6 h-6 bg-orange-100 rounded-full flex items-center justify-center mr-3 mt-0.5">
                                    <span class="text-orange-600 text-sm font-semibold">3</span>
                                </div>
                                <div>
                                    <h3 class="font-medium text-black">Help Others</h3>
                                    <p class="text-sm">Support fellow creators with constructive feedback</p>
                                </div>
                            </div>
                            
                            <div class="flex items-start">
                                <div class="w-6 h-6 bg-orange-100 rounded-full flex items-center justify-center mr-3 mt-0.5">
                                    <span class="text-orange-600 text-sm font-semibold">4</span>
                                </div>
                                <div>
                                    <h3 class="font-medium text-black">Follow Copyright Laws</h3>
                                    <p class="text-sm">Ensure you have rights to all content you share</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Sidebar -->
                <div class="space-y-6">
                    
                    <!-- Quick Actions -->
                    <div class="bg-white rounded-lg border border-gray-200 p-6">
                        <h3 class="text-lg font-semibold text-black mb-4">Quick Actions</h3>
                        
                        <div class="space-y-3">
                            <button class="w-full bg-orange-500 hover:bg-orange-600 text-white px-4 py-2 rounded-lg font-medium transition-colors">
                                Upload File
                            </button>
                            
                            <button class="w-full border border-gray-300 text-black px-4 py-2 rounded-lg font-medium hover:bg-gray-50 transition-colors">
                                Start Discussion
                            </button>
                            
                            <button class="w-full border border-gray-300 text-black px-4 py-2 rounded-lg font-medium hover:bg-gray-50 transition-colors">
                                View Guidelines
                            </button>
                        </div>
                    </div>

                    <!-- Popular Tags -->
                    <div class="bg-white rounded-lg border border-gray-200 p-6">
                        <h3 class="text-lg font-semibold text-black mb-4">Popular Tags</h3>
                        
                        <div class="flex flex-wrap gap-2">
                            <span class="px-3 py-1 bg-gray-100 text-gray-700 rounded-full text-sm">#webdesign</span>
                            <span class="px-3 py-1 bg-gray-100 text-gray-700 rounded-full text-sm">#javascript</span>
                            <span class="px-3 py-1 bg-gray-100 text-gray-700 rounded-full text-sm">#templates</span>
                            <span class="px-3 py-1 bg-gray-100 text-gray-700 rounded-full text-sm">#icons</span>
                            <span class="px-3 py-1 bg-gray-100 text-gray-700 rounded-full text-sm">#ui-kits</span>
                            <span class="px-3 py-1 bg-gray-100 text-gray-700 rounded-full text-sm">#plugins</span>
                        </div>
                    </div>

                    <!-- Recent Members -->
                    <div class="bg-white rounded-lg border border-gray-200 p-6">
                        <h3 class="text-lg font-semibold text-black mb-4">Recent Members</h3>
                        
                        <div class="space-y-3">
                            <div class="flex items-center">
                                <div class="w-10 h-10 bg-orange-500 rounded-full flex items-center justify-center text-white font-semibold mr-3">
                                    {{ substr(Auth::user()->name, 0, 1) }}
                                </div>
                                <div>
                                    <div class="font-medium text-black">{{ Auth::user()->name }}</div>
                                    <div class="text-sm text-gray-500">Joined {{ Auth::user()->created_at->diffForHumans() }}</div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Community Stats -->
                    <div class="bg-white rounded-lg border border-gray-200 p-6">
                        <h3 class="text-lg font-semibold text-black mb-4">This Week</h3>
                        
                        <div class="space-y-3 text-sm">
                            <div class="flex justify-between">
                                <span class="text-gray-600">New uploads</span>
                                <span class="font-medium text-black">0</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-600">New members</span>
                                <span class="font-medium text-black">1</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-600">Downloads</span>
                                <span class="font-medium text-black">0</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-600">Forum posts</span>
                                <span class="font-medium text-black">0</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>