<!DOCTYPE html>
<html lang="en">
<head>
    <title>Forgot Password</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<style>
    body {
        font-family: 'Poppins', sans-serif;
    }
</style>

<body class="bg-gradient-to-br from-[#4167B1] to-[#DEF0F9] flex items-center justify-center h-screen w-full">
    
    <div class="w-full max-w-md bg-white/30 backdrop-blur-lg border border-white/20 p-8 rounded-2xl shadow-xl">
        <h2 class="text-2xl font-bold mb-4 text-center text-gray-800">Reset Password</h2>
        <p class="text-gray-700 text-sm mb-6 text-center font-medium">
            Forgot your password? <br> No problem. Just let us know your email address and we will email you a password reset link.
        </p>

        @if (session('success'))
            <div class="bg-green-100/80 border border-green-400 text-green-700 px-4 py-3 rounded-lg mb-4">{{ session('success') }}</div>
        @endif
        @if ($errors->any())
            <div class="bg-red-100/80 border border-red-400 text-red-700 px-4 py-3 rounded-lg mb-4">{{ $errors->first() }}</div>
        @endif

        <form action="{{ route('password.email') }}" method="POST">
            @csrf
            <div class="mb-6">
                <label class="block text-gray-700 font-medium mb-1">Email Address</label>
                <input type="email" name="email" class="w-full px-4 py-2 border border-gray-200 rounded-lg bg-white/50 focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-400 transition" required autofocus>
            </div>
            <button type="submit" class="w-full bg-blue-500 text-white font-semibold py-2.5 rounded-lg hover:bg-blue-600 shadow-lg hover:shadow-xl transition duration-200">
                Email to Reset Password
            </button>
        </form>
        <div class="mt-6 text-center">
            <a href="{{ route('login') }}" class="text-sm text-gray-700 hover:text-gray-900 font-bold">&larr; Back to Login</a>
        </div>
    </div>
</body>
</html>