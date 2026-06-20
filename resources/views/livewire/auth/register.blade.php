<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Register</title>
    @vite('resources/css/app.css')
</head>
<body class="min-h-screen flex items-center justify-center bg-[#0b1220] text-white">

    <div class="w-full max-w-md bg-[#111827] border border-gray-700 p-8 rounded-xl shadow-lg">
        <h2 class="text-2xl font-semibold text-center mb-2">Create an account</h2>
        <p class="text-center text-gray-400 mb-6">Enter your details below to register</p>

        @if (session('status'))
            <div class="mb-4 text-green-400 text-sm text-center">
                {{ session('status') }}
            </div>
        @endif

        <form method="POST" action="{{ route('register.store') }}" class="space-y-4">
            @csrf

            <!-- Name -->
            <div>
                <label class="block text-sm text-gray-300">Name</label>
                <input type="text" name="name" value="{{ old('name') }}"
                    class="w-full mt-1 p-2 bg-[#1f2937] border border-gray-600 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                    required autofocus>
            </div>

            <!-- Email -->
            <div>
                <label class="block text-sm text-gray-300">Email address</label>
                <input type="email" name="email" value="{{ old('email') }}"
                    class="w-full mt-1 p-2 bg-[#1f2937] border border-gray-600 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                    required>
            </div>

            <!-- Password -->
            <div>
                <label class="block text-sm text-gray-300">Password</label>
                <input type="password" name="password"
                    class="w-full mt-1 p-2 bg-[#1f2937] border border-gray-600 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                    required>
            </div>

            <!-- Confirm Password -->
            <div>
                <label class="block text-sm text-gray-300">Confirm password</label>
                <input type="password" name="password_confirmation"
                    class="w-full mt-1 p-2 bg-[#1f2937] border border-gray-600 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                    required>
            </div>

            <button type="submit"
                class="w-full bg-gray-200 text-black py-2 rounded-md hover:bg-white transition">
                Create account
            </button>
        </form>

        <p class="text-center text-sm text-gray-400 mt-6">
            Already have an account?
            <a href="{{ route('login') }}" class="text-white hover:underline font-medium">
                Log in
            </a>
        </p>

        <p class="text-center text-xs text-gray-500 mt-6">
            © 2026 FIESPHERE
        </p>
    </div>

</body>
</html>