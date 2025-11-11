
<div class="max-w-4xl">
    <h1 class="text-3xl font-bold text-black mb-8">Profile Overview</h1>
    
    <!-- Profile Stats -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
        <div class="bg-white rounded-lg p-6 border border-gray-200">
            <h3 class="text-sm font-medium text-gray-600 mb-2">Total Uploads</h3>
            <p class="text-3xl font-bold text-black">0</p>
        </div>
        <div class="bg-white rounded-lg p-6 border border-gray-200">
            <h3 class="text-sm font-medium text-gray-600 mb-2">Total Downloads</h3>
            <p class="text-3xl font-bold text-black">0</p>
        </div>
        <div class="bg-white rounded-lg p-6 border border-gray-200">
            <h3 class="text-sm font-medium text-gray-600 mb-2">Profile Views</h3>
            <p class="text-3xl font-bold text-black">0</p>
        </div>
    </div>

    <!-- Profile Information -->
    <div class="bg-white rounded-lg p-6 border border-gray-200 mb-8">
        <h2 class="text-xl font-semibold text-black mb-6">Profile Information</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Full Name</label>
                <p class="text-black">{{ Auth::user()->name }}</p>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Email</label>
                <p class="text-black">{{ Auth::user()->email }}</p>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Member Since</label>
                <p class="text-black">{{ Auth::user()->created_at->format('F Y') }}</p>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Status</label>
                <span class="inline-flex px-3 py-1 text-sm font-medium bg-green-100 text-green-800 rounded-full">Active</span>
            </div>
        </div>
        <div class="mt-6">
            <a href="{{ route('profile.settings') }}" class="bg-orange-500 hover:bg-orange-600 text-white px-4 py-2 rounded-lg font-medium transition-colors">
                Edit Profile
            </a>
        </div>
    </div>

    <!-- Recent Activity -->
    <div class="bg-white rounded-lg p-6 border border-gray-200">
        <h2 class="text-xl font-semibold text-black mb-6">Recent Activity</h2>
        <div class="text-center py-8 text-gray-500">
            <p>No recent activity</p>
        </div>
    </div>
</div>