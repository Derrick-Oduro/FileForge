<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard | FileForge</title>
    @vite('resources/css/app.css')
</head>
<body class="bg-[#fffbea] font-sans text-gray-800">

    <!-- Navigation -->
    <nav class="bg-[#FFFEF6] shadow-sm border-b">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-16">
                <!-- Logo -->
                <div class="flex items-center">
                    <img src="{{ asset('images/log.png') }}" alt="FileForge" class="w-8 h-8 mr-3">
                    <span class="text-xl font-bold">FileForge</span>
                </div>

                <!-- Navigation Links -->
                <div class="hidden md:flex space-x-8">
                    <a href="{{ route('explore') }}" class="text-gray-700 hover:text-orange-600">Explore</a>
                    <a href="{{ route('dashboard') }}" class="text-orange-600 font-semibold">Dashboard</a>
                    <a href="#" class="text-gray-700 hover:text-orange-600">My Files</a>
                    <a href="#" class="text-gray-700 hover:text-orange-600">Upload</a>
                </div>

                <!-- User Menu -->
                <div class="flex items-center space-x-4">
                    <span class="text-gray-700">{{ Auth::user()->name }}</span>
                    <a href="{{ route('profile.edit') }}" class="text-gray-500 hover:text-gray-700">Profile</a>
                    <form method="POST" action="{{ route('logout') }}" class="inline">
                        @csrf
                        <button type="submit" class="text-gray-500 hover:text-gray-700">Logout</button>
                    </form>
                </div>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <div class="max-w-7xl mx-auto py-8 px-4 sm:px-6 lg:px-8">
        <!-- Welcome Section -->
        <div class="mb-8">
            <h1 class="text-3xl font-bold text-gray-900 mb-2">Welcome back, {{ Auth::user()->name }}!</h1>
            <p class="text-gray-600">Manage your digital resources and track your sales</p>
        </div>

        <!-- Stats Cards -->
        <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
            <div class="bg-[#FFFEF6] rounded-lg p-6 shadow-sm">
                <h3 class="text-sm font-medium text-gray-500">Total Uploads</h3>
                <p class="text-2xl font-bold text-gray-900">0</p>
            </div>
            <div class="bg-[#FFFEF6] rounded-lg p-6 shadow-sm">
                <h3 class="text-sm font-medium text-gray-500">Total Downloads</h3>
                <p class="text-2xl font-bold text-gray-900">0</p>
            </div>
            <div class="bg-[#FFFEF6] rounded-lg p-6 shadow-sm">
                <h3 class="text-sm font-medium text-gray-500">Total Earnings</h3>
                <p class="text-2xl font-bold text-gray-900">$0.00</p>
            </div>
            <div class="bg-[#FFFEF6] rounded-lg p-6 shadow-sm">
                <h3 class="text-sm font-medium text-gray-500">Reviews</h3>
                <p class="text-2xl font-bold text-gray-900">0</p>
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
            <!-- Upload New File -->
            <div class="bg-[#FFFEF6] rounded-lg p-6 shadow-sm">
                <h3 class="text-lg font-semibold mb-4">Quick Upload</h3>
                <p class="text-gray-600 mb-4">Share your creative work with the community</p>
                <a href="#" class="bg-orange-500 hover:bg-orange-600 text-white px-4 py-2 rounded-lg inline-block">
                    Upload File
                </a>
            </div>

            <!-- Recent Activity -->
            <div class="bg-[#FFFEF6] rounded-lg p-6 shadow-sm">
                <h3 class="text-lg font-semibold mb-4">Recent Activity</h3>
                <p class="text-gray-500">No recent activity</p>
            </div>
        </div>

        <!-- Categories You Can Upload To -->
        <div class="mt-8">
            <h3 class="text-xl font-semibold mb-6">What would you like to share?</h3>
            <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
                <div class="bg-[#FFFEF6] border border-gray-200 rounded-lg p-4 text-center hover:shadow-md cursor-pointer">
                    <img src="{{ asset('images/web-development.png') }}" alt="Code" class="w-12 h-12 mx-auto mb-2">
                    <h4 class="font-medium">Code</h4>
                    <p class="text-sm text-gray-600">Scripts & Snippets</p>
                </div>
                <div class="bg-[#FFFEF6] border border-gray-200 rounded-lg p-4 text-center hover:shadow-md cursor-pointer">
                    <img src="{{ asset('images/plugin.png') }}" alt="Plugins" class="w-12 h-12 mx-auto mb-2">
                    <h4 class="font-medium">Plugins</h4>
                    <p class="text-sm text-gray-600">Tools & Add-ons</p>
                </div>
                <div class="bg-[#FFFEF6] border border-gray-200 rounded-lg p-4 text-center hover:shadow-md cursor-pointer">
                    <img src="{{ asset('images/folder.png') }}" alt="Files" class="w-12 h-12 mx-auto mb-2">
                    <h4 class="font-medium">Files</h4>
                    <p class="text-sm text-gray-600">Documents & Templates</p>
                </div>
                <div class="bg-[#FFFEF6] border border-gray-200 rounded-lg p-4 text-center hover:shadow-md cursor-pointer">
                    <img src="{{ asset('images/web-design.png') }}" alt="Designs" class="w-12 h-12 mx-auto mb-2">
                    <h4 class="font-medium">Designs</h4>
                    <p class="text-sm text-gray-600">UI Kits & Graphics</p>
                </div>
            </div>
        </div>
    </div>

</body>
</html>
