
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign Up | FileForge</title>
    @vite('resources/css/app.css')
</head>
<body class="bg-[#fffbea] font-sans text-gray-800 flex flex-col items-center justify-center min-h-screen">

    <!-- Logo -->
    <div class="mb-8 text-center">
        <img src="{{ asset('images/log.png') }}" alt="FileForge Logo" class="w-32 h-32 mx-auto mb-3">
    </div>

    <!-- Sign Up Card -->
    <div class="bg-[#FFFEF6] shadow-md rounded-xl p-6 w-[85%] max-w-sm">
        <h2 class="text-xl font-bold text-center mb-5">Sign up</h2>

        <form method="POST" action="{{ route('register') }}">
            @csrf
            <!-- Name -->
            <div class="mb-3">
                <label for="name" class="block text-sm font-medium text-gray-700 mb-1">Full Name</label>
                <input type="text" id="name" name="name" :value="old('name')" required autofocus autocomplete="name"
                    class="w-full border border-gray-300 rounded-full px-4 py-2 focus:outline-none focus:ring-2 focus:ring-orange-400">
                <x-input-error :messages="$errors->get('name')" class="mt-2" />
            </div>

            <!-- Email -->
            <div class="mb-3">
                <label for="email" class="block text-sm font-medium text-gray-700 mb-1">Email</label>
                <input type="email" id="email" name="email" :value="old('email')" required autocomplete="username"
                    class="w-full border border-gray-300 rounded-full px-4 py-2 focus:outline-none focus:ring-2 focus:ring-orange-400">
                <x-input-error :messages="$errors->get('email')" class="mt-2" />
            </div>

            <!-- Password -->
            <div class="mb-3">
                <label for="password" class="block text-sm font-medium text-gray-700 mb-1">Password</label>
                <input type="password" id="password" name="password" required autocomplete="new-password"
                    class="w-full border border-gray-300 rounded-full px-4 py-2 focus:outline-none focus:ring-2 focus:ring-orange-400">
                <x-input-error :messages="$errors->get('password')" class="mt-2" />
            </div>

            <!-- Confirm Password -->
            <div class="mb-5">
                <label for="password_confirmation" class="block text-sm font-medium text-gray-700 mb-1">Confirm Password</label>
                <input type="password" id="password_confirmation" name="password_confirmation" required autocomplete="new-password"
                    class="w-full border border-gray-300 rounded-full px-4 py-2 focus:outline-none focus:ring-2 focus:ring-orange-400">
                <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
            </div>

            <!-- Sign Up Button -->
            <button type="submit"
                class="w-full bg-orange-500 hover:bg-orange-600 text-white font-semibold py-3 rounded-full shadow-md">
                Sign up
            </button>
        </form>

        <!-- Log In -->
        <p class="text-center text-sm text-gray-700 mt-5">
            Already have an account?
            <a href="{{ route('login') }}" class="font-semibold text-black hover:underline">Log in</a>
        </p>
    </div>

</body>
</html>