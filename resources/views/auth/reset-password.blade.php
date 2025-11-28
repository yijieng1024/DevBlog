<!DOCTYPE html>
<html lang="en">
<head>
    <title>Reset Password</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<style>
    body {
        font-family: 'Poppins', sans-serif;
    }
</style>

<body class="bg-gradient-to-br from-[#4167B1] to-[#DEF0F9] flex items-center justify-center h-screen w-full">
    
    <div class="w-full max-w-md bg-white/30 backdrop-blur-lg border border-white/20 p-8 rounded-2xl shadow-xl">
        <h2 class="text-2xl font-bold mb-6 text-center text-gray-800">Create New Password</h2>

        @if ($errors->any())
            <div class="bg-red-100/80 border border-red-400 text-red-700 px-4 py-3 rounded-lg mb-4 text-sm">
                <ul class="list-disc pl-5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('password.update') }}" method="POST">
            @csrf
            <input type="hidden" name="token" value="{{ $token }}">

            <div class="mb-4">
                <label class="block text-gray-700 font-medium mb-1">Email Address</label>
                <input type="email" name="email" value="{{ $email ?? old('email') }}" class="w-full px-4 py-2 border border-gray-200 rounded-lg bg-white/50 focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-400 transition" required>
            </div>

            <div class="mb-4">
                <label class="block text-gray-700 font-medium mb-1">New Password</label>
                <input type="password" name="password" class="w-full px-4 py-2 border border-gray-200 rounded-lg bg-white/50 focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-400 transition" required>
            </div>

            <div class="mb-6">
                <label class="block text-gray-700 font-medium mb-1">Confirm Password</label>
                <input type="password" name="password_confirmation" class="w-full px-4 py-2 border border-gray-200 rounded-lg bg-white/50 focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-400 transition" required>
            </div>

            <button type="submit" class="w-full bg-blue-500 text-white font-semibold py-2.5 rounded-lg hover:bg-blue-600 shadow-lg hover:shadow-xl transition duration-200">
                Reset Password
            </button>
        </form>
    </div>
</body>
</html>