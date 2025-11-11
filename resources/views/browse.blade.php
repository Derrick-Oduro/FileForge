
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Browse | FileForge</title>
    @vite('resources/css/app.css')
</head>
<body class="bg-[#fffbea] font-sans text-gray-800">

    <!-- Navigation -->
    <nav class="bg-[#FFFEF6] shadow-sm border-b">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-16">
                <div class="flex items-center">
                    <img src="{{ asset('images/log.png') }}" alt="FileForge" class="w-8 h-8 mr-3">
                    <span class="text-xl font-bold">FileForge</span>
                </div>
                <div class="hidden md:flex space-x-8">
                    <a href="{{ route('dashboard') }}" class="text-gray-700 hover:text-orange-600">Dashboard</a>
                    <a href="#" class="text-orange-600 font-semibold">Browse</a>
                    <a href="#" class="text-gray-700 hover:text-orange-600">My Files</a>
                    <a href="#" class="text-gray-700 hover:text-orange-600">Upload</a>
                </div>
                <div class="flex items-center space-x-4">
                    <span class="text-gray-700">{{ Auth::user()->name }}</span>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="text-gray-500 hover:text-gray-700">Logout</button>
                    </form>
                </div>
            </div>
        </div>
    </nav>

    <!-- Search & Filters -->
    <div class="bg-[#FFFEF6] border-b">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
            <div class="flex flex-col md:flex-row gap-4">
                <!-- Search Bar -->
                <div class="flex-1">
                    <input type="search" placeholder="Search for files, templates, plugins..."
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-orange-400">
                </div>
                
                <!-- Filters -->
                <div class="flex gap-4">
                    <select class="px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-orange-400">
                        <option>All Categories</option>
                        <option>Code</option>
                        <option>Plugins</option>
                        <option>Files</option>
                        <option>Designs</option>
                    </select>
                    
                    <select class="px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-orange-400">
                        <option>All Prices</option>
                        <option>Free</option>
                        <option>Paid</option>
                    </select>
                </div>
            </div>
        </div>
    </div>

    <!-- Content -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <!-- Browse Header -->
        <div class="mb-8">
            <h1 class="text-3xl font-bold text-gray-900 mb-2">Explore Creative Resources</h1>
            <p class="text-gray-600">Discover thousands of digital assets from our community</p>
        </div>

        <!-- Featured Categories -->
        <div class="mb-12">
            <h2 class="text-xl font-semibold mb-6">Browse by Category</h2>
            <div class="grid grid-cols-2 sm:grid-cols-4 gap-6">
                <div class="bg-[#FFFEF6] border border-gray-200 rounded-lg p-6 text-center hover:shadow-md cursor-pointer">
                    <img src="{{ asset('images/web-development.png') }}" alt="Code" class="w-16 h-16 mx-auto mb-3">
                    <h3 class="font-semibold text-lg">Code</h3>
                    <p class="text-sm text-gray-600 mb-2">Scripts, Snippets, Packages</p>
                    <span class="text-orange-600 text-sm font-medium">0 items</span>
                </div>

                <div class="bg-[#FFFEF6] border border-gray-200 rounded-lg p-6 text-center hover:shadow-md cursor-pointer">
                    <img src="{{ asset('images/plugin.png') }}" alt="Plugins" class="w-16 h-16 mx-auto mb-3">
                    <h3 class="font-semibold text-lg">Plugins</h3>
                    <p class="text-sm text-gray-600 mb-2">Tools and Add-ons</p>
                    <span class="text-orange-600 text-sm font-medium">0 items</span>
                </div>

                <div class="bg-[#FFFEF6] border border-gray-200 rounded-lg p-6 text-center hover:shadow-md cursor-pointer">
                    <img src="{{ asset('images/folder.png') }}" alt="Files" class="w-16 h-16 mx-auto mb-3">
                    <h3 class="font-semibold text-lg">Files</h3>
                    <p class="text-sm text-gray-600 mb-2">Documents, Templates</p>
                    <span class="text-orange-600 text-sm font-medium">0 items</span>
                </div>

                <div class="bg-[#FFFEF6] border border-gray-200 rounded-lg p-6 text-center hover:shadow-md cursor-pointer">
                    <img src="{{ asset('images/web-design.png') }}" alt="Designs" class="w-16 h-16 mx-auto mb-3">
                    <h3 class="font-semibold text-lg">Designs</h3>
                    <p class="text-sm text-gray-600 mb-2">UI Kits, Icons, Graphics</p>
                    <span class="text-orange-600 text-sm font-medium">0 items</span>
                </div>
            </div>
        </div>

        <!-- Recent Uploads -->
        <div class="mb-12">
            <div class="flex justify-between items-center mb-6">
                <h2 class="text-xl font-semibold">Recent Uploads</h2>
                <a href="#" class="text-orange-600 hover:text-orange-700 font-medium">View All</a>
            </div>
            
            <div class="text-center py-12 bg-[#FFFEF6] rounded-lg">
                <p class="text-gray-500 text-lg">No files uploaded yet</p>
                <p class="text-gray-400 mt-2">Be the first to share your creative work!</p>
            </div>
        </div>
    </div>

</body>
</html>