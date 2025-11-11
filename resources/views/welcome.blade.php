<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FileForge</title>
    @vite('resources/css/app.css')
</head>
<body class="bg-[#fffbea] font-sans text-gray-800">

    <!-- Hero Section -->
    <section class="max-w-6xl mx-auto px-6 py-16 grid md:grid-cols-2 gap-12 items-center">
        <div>
            <h1 class="text-5xl font-extrabold leading-tight mb-4">
                Forge. Share. Create.
            </h1>
            <p class="text-lg text-gray-700 mb-8">
                A marketplace for digital creators to upload, sell and share creative files.
            </p>
            <a href="{{ route('login') }}"
               class="bg-orange-500 hover:bg-orange-600 text-white font-semibold px-6 py-3 rounded-lg shadow-md">
                Get Started
            </a>
        </div>

        <div class="flex justify-center md:justify-end">
            <div class="flex items-center gap-3">
                <img src="{{ asset('images/log.png') }}" alt="FileForge Logo" class="w-60 h-60">
            </div>
        </div>
    </section>

    <!-- Categories -->
    <section class="bg-[#fffbea] py-12">
        <div class="max-w-6xl mx-auto px-6">
            <h2 class="text-2xl font-semibold mb-8">Popular Categories</h2>
            <div class="grid grid-cols-2 sm:grid-cols-4 gap-8">

                <div class="bg-[#FFFEF6] border shadow-sm hover:shadow-md rounded-lg p-6 text-center">
                    <div class="text-4xl mb-3"><img src="{{ asset('images/web-development.png') }}" alt="Code" class="w-16 h-16 mx-auto"></div>
                    <h3 class="font-semibold text-lg">Code</h3>
                    <p class="text-sm text-gray-600">Scripts, Snippets, Packages</p>
                </div>

                <div class="bg-[#FFFEF6] border shadow-sm hover:shadow-md rounded-lg p-6 text-center">
                    <div class="text-4xl mb-3"><img src="{{ asset('images/web-plugin.png') }}" alt="Plugins" class="w-16 h-16 mx-auto"></div>
                    <h3 class="font-semibold text-lg">Plugins</h3>
                    <p class="text-sm text-gray-600">Tools and Add-ons</p>
                </div>

                <div class="bg-[#FFFEF6] border shadow-sm hover:shadow-md rounded-lg p-6 text-center">
                    <div class="text-4xl mb-3"><img src="{{ asset('images/folder.png') }}" alt="Files" class="w-16 h-16 mx-auto"></div>
                    <h3 class="font-semibold text-lg">Files</h3>
                    <p class="text-sm text-gray-600">Files, PUFs...</p>
                </div>

                <div class="bg-[#FFFEF6] border shadow-sm hover:shadow-md rounded-lg p-6 text-center">
                    <div class="text-4xl mb-3"><img src="{{ asset('images/web-design.png') }}" alt="Designs" class="w-16 h-16 mx-auto"></div>
                    <h3 class="font-semibold text-lg">Designs</h3>
                    <p class="text-sm text-gray-600">Templates, UI Kits, Icons</p>
                </div>

            </div>
        </div>
    </section>

    <!-- Sell Section -->
    <section class="max-w-6xl mx-auto px-6 py-20 grid md:grid-cols-2 gap-12 items-center">
        <div>
            <h2 class="text-3xl font-bold mb-4">Sell your creative files</h2>
            <p class="text-gray-700 mb-6">
                Build your brand and earn income by selling your digital assets to a global community.  
                Get started by uploading a file in your dashboard.
            </p>
            <a href="{{ route('login') }}"
               class="bg-orange-500 hover:bg-orange-600 text-white font-semibold px-6 py-3 rounded-lg shadow-md">
                Start Selling
            </a>
        </div>

        <div class="flex justify-center md:justify-end">
            <div class="flex items-center gap-3">
                <img src="{{ asset('images/package.png') }}" alt="FileForge Logo" class="w-60 h-60">
                
            </div>
        </div>
    </section>

</body>
</html>
