
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | FileForge</title>
    @vite('resources/css/app.css')
</head>
<body class="bg-[#fffbea] font-sans text-gray-800 flex flex-col items-center justify-center min-h-screen">

    <!-- Logo -->
    <div class="mb-8 text-center">
        <img src="{{ asset('images/log.png') }}" alt="FileForge Logo" class="w-32 h-32 mx-auto mb-3">
    </div>

    <!-- Login Card -->
    <div class="bg-[#FFFEF6] shadow-md rounded-xl p-6 w-[85%] max-w-sm">
        <h2 class="text-xl font-bold text-center mb-5">Log in</h2>

        <!-- Session Status -->
        <x-auth-session-status class="mb-4" :status="session('status')" />

        <form method="POST" action="{{ route('login') }}">
            @csrf
            <!-- Email -->
            <div class="mb-3">
                <label for="email" class="block text-sm font-medium text-gray-700 mb-1">Email</label>
                <input type="email" id="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username"
                    class="w-full border border-gray-300 rounded-full px-4 py-2 focus:outline-none focus:ring-2 focus:ring-orange-400">
                <x-input-error :messages="$errors->get('email')" class="mt-2" />
            </div>

            <!-- Password -->
            <div class="mb-2">
                <label for="password" class="block text-sm font-medium text-gray-700 mb-1">Password</label>
                <input type="password" id="password" name="password" required autocomplete="current-password"
                    class="w-full border border-gray-300 rounded-full px-4 py-2 focus:outline-none focus:ring-2 focus:ring-orange-400">
                <x-input-error :messages="$errors->get('password')" class="mt-2" />
            </div>

            <!-- Remember Me -->
            <div class="flex items-center mb-3">
                <input id="remember_me" type="checkbox" class="rounded border-gray-300 text-orange-600 shadow-sm focus:ring-orange-500" name="remember">
                <label for="remember_me" class="ml-2 block text-sm text-gray-900">Remember me</label>
            </div>

            <!-- Forgot Password -->
            <div class="text-right mb-5">
                @if (Route::has('password.request'))
                    <a href="{{ route('password.request') }}" class="text-sm text-gray-600 hover:underline">
                        Forgot Password?
                    </a>
                @endif
            </div>

            <!-- Login Button -->
            <button type="submit"
                class="w-full bg-orange-500 hover:bg-orange-600 text-white font-semibold py-3 rounded-full shadow-md">
                Log in
            </button>
        </form>

        <!-- Sign Up -->
        <p class="text-center text-sm text-gray-700 mt-5">
            Don't have an account?
            <a href="{{ route('register') }}" class="font-semibold text-black hover:underline">Sign up</a>
        </p>
    </div>

</body>
</html>
