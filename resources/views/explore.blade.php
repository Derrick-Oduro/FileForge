<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Explore | FileForge</title>
    @vite('resources/css/app.css')
</head>
<body class="bg-[#fffbea] font-sans text-gray-800">

    @include('layouts.navigation')

    <!-- Hero Section -->
    <div class="bg-[#FDFCE8] py-8">
        <div class="bg-white border-b">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
                <div class="text-center">
                    <h1 class="text-4xl font-bold text-black mb-4">Welcome to FileForge</h1>
                    <p class="text-lg text-gray-700 mb-8">Discover and share digital resources</p>
                    
                    <!-- Search Bar -->
                    <div class="max-w-2xl mx-auto">
                        <div class="flex border border-gray-300 rounded-lg overflow-hidden bg-white">
                            <input type="search" placeholder="Search files, templates, plugins..." 
                                class="flex-1 px-6 py-3 text-black focus:outline-none">
                            <button class="bg-orange-500 hover:bg-orange-600 text-white px-6 py-3 font-medium transition-colors">
                                Search
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Categories Section -->
    <div class="bg-[#FDFCE8] py-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <h2 class="text-2xl font-bold text-black text-center mb-12">Browse Categories</h2>
            <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
                <div class="bg-white border border-gray-200 rounded-lg p-6 text-center hover:shadow-md transition-shadow cursor-pointer">
                    <div class="w-16 h-16 bg-gray-100 rounded-lg mx-auto mb-4 flex items-center justify-center">
                        <svg class="w-8 h-8 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 20l4-16m4 4l4 4-4 4M6 16l-4-4 4-4"></path>
                        </svg>
                    </div>
                    <h3 class="font-semibold text-black mb-2">Code</h3>
                    <p class="text-sm text-gray-600">Scripts & Snippets</p>
                    <span class="inline-block bg-gray-100 text-gray-700 px-3 py-1 rounded-full text-xs mt-2">0 items</span>
                </div>

                <div class="bg-white border border-gray-200 rounded-lg p-6 text-center hover:shadow-md transition-shadow cursor-pointer">
                    <div class="w-16 h-16 bg-gray-100 rounded-lg mx-auto mb-4 flex items-center justify-center">
                        <svg class="w-8 h-8 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path>
                        </svg>
                    </div>
                    <h3 class="font-semibold text-black mb-2">Plugins</h3>
                    <p class="text-sm text-gray-600">Tools & Extensions</p>
                    <span class="inline-block bg-gray-100 text-gray-700 px-3 py-1 rounded-full text-xs mt-2">0 items</span>
                </div>

                <div class="bg-white border border-gray-200 rounded-lg p-6 text-center hover:shadow-md transition-shadow cursor-pointer">
                    <div class="w-16 h-16 bg-gray-100 rounded-lg mx-auto mb-4 flex items-center justify-center">
                        <svg class="w-8 h-8 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                        </svg>
                    </div>
                    <h3 class="font-semibold text-black mb-2">Files</h3>
                    <p class="text-sm text-gray-600">Documents & Templates</p>
                    <span class="inline-block bg-gray-100 text-gray-700 px-3 py-1 rounded-full text-xs mt-2">0 items</span>
                </div>

                <div class="bg-white border border-gray-200 rounded-lg p-6 text-center hover:shadow-md transition-shadow cursor-pointer">
                    <div class="w-16 h-16 bg-gray-100 rounded-lg mx-auto mb-4 flex items-center justify-center">
                        <svg class="w-8 h-8 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21a4 4 0 01-4-4V5a2 2 0 012-2h4a2 2 0 012 2v12a4 4 0 01-4 4zm0 0h12a2 2 0 002-2v-4a2 2 0 00-2-2h-2.343M11 7.343l1.657-1.657a2 2 0 012.828 0l2.829 2.829a2 2 0 010 2.828l-8.486 8.485M7 17v4a2 2 0 002 2h4M15 8l3 3"></path>
                        </svg>
                    </div>
                    <h3 class="font-semibold text-black mb-2">Designs</h3>
                    <p class="text-sm text-gray-600">UI Kits & Graphics</p>
                    <span class="inline-block bg-gray-100 text-gray-700 px-3 py-1 rounded-full text-xs mt-2">0 items</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Featured Section -->
    <div class="bg-[#FDFCE8] py-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center mb-8">
                <h2 class="text-2xl font-bold text-black">Featured Items</h2>
                <a href="#" class="text-orange-500 hover:text-orange-600 font-medium">View All</a>
            </div>
            
            <div class="text-center py-16 bg-white border-2 border-dashed border-gray-300 rounded-lg">
                <div class="w-16 h-16 bg-gray-100 rounded-full mx-auto mb-4 flex items-center justify-center">
                    <svg class="w-8 h-8 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                    </svg>
                </div>
                <h3 class="text-lg font-semibold text-black mb-2">No featured items yet</h3>
                <p class="text-gray-600 mb-6">Be the first to upload and get featured</p>
                <button class="bg-orange-500 hover:bg-orange-600 text-white px-6 py-2 rounded-lg font-medium transition-colors">
                    Upload Now
                </button>
            </div>
        </div>
    </div>

    <!-- Recent Uploads -->
    <div class="bg-[#FDFCE8] py-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center mb-8">
                <h2 class="text-2xl font-bold text-black">Recent Uploads</h2>
                <a href="#" class="text-orange-500 hover:text-orange-600 font-medium">View All</a>
            </div>
            
            <div class="text-center py-16 bg-white rounded-lg border border-gray-200">
                <p class="text-gray-600">No recent uploads</p>
            </div>
        </div>
    </div>

    <!-- CTA Section -->
    <div class="bg-[#FDFCE8] py-16">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <div class="bg-white rounded-lg p-12">
                <h2 class="text-3xl font-bold text-black mb-4">Start Sharing Your Work</h2>
                <p class="text-lg text-gray-700 mb-8">Join creators earning from their digital assets</p>
                <div class="flex flex-col sm:flex-row gap-4 justify-center">
                    <button class="bg-orange-500 hover:bg-orange-600 text-white px-8 py-3 rounded-lg font-medium transition-colors">
                        Start Selling
                    </button>
                    <a href="{{ route('profile.index') }}" class="border border-gray-300 text-black px-8 py-3 rounded-lg font-medium hover:bg-gray-50 transition-colors">
                        View Profile
                    </a>
                </div>
            </div>
        </div>
    </div>
</body>
</html>