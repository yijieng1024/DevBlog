<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - DevBlog</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body {
            font-family: 'Poppins', sans-serif;
        }
        /* Custom Keyframes for Entrance Animation */
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        .animate-fade-in-up {
            animation: fadeInUp 0.6s ease-out forwards;
        }
    </style>
</head>

<body class="bg-gradient-to-br from-[#4167B1] to-[#DEF0F9] flex items-center justify-center h-screen w-full">
    
    <div class="w-full max-w-md bg-white/30 backdrop-blur-lg border border-white/20 p-8 rounded-2xl shadow-xl animate-fade-in-up">
        
        <h2 class="text-2xl font-bold mb-6 text-center text-gray-800 tracking-wide">Login to DevBlog</h2>

        @if (session('success'))
        <div class="bg-green-100/80 border border-green-400 text-green-700 px-4 py-3 rounded-lg mb-4 shadow-sm">
            {{ session('success') }}
        </div>
        @endif
        @if (session('error'))
        <div class="bg-red-100/80 border border-red-400 text-red-700 px-4 py-3 rounded-lg mb-4 shadow-sm">
            {{ session('error') }}
        </div>
        @endif

        <form action="{{ route('login.post') }}" method="POST">
            @csrf
            <div class="mb-4">
                <label class="block text-gray-700 font-medium mb-1 ml-1">Email Address</label>
                <input type="email" name="email" class="w-full px-4 py-2 border border-gray-200 rounded-lg bg-white/50 focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#4167B1] focus:scale-[1.02] transition-all duration-200 ease-in-out" required>
            </div>
            <div class="mb-6">
                <label class="block text-gray-700 font-medium mb-1 ml-1">Password</label>
                <input type="password" name="password" class="w-full px-4 py-2 border border-gray-200 rounded-lg bg-white/50 focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#4167B1] focus:scale-[1.02] transition-all duration-200 ease-in-out" required>
            </div>
            
            <div class="flex items-center justify-center mt-4 mb-4">
                <a class="text-sm text-gray-700 hover:text-gray-900 underline decoration-dotted font-medium hover:scale-105 transition-transform" href="{{ route('password.request') }}">
                    Forgot your password?
                </a>
            </div>
            
            <button type="submit" class="w-full bg-[#4167B1] text-white font-semibold py-2.5 rounded-lg hover:bg-[#345391] shadow-lg hover:shadow-xl hover:-translate-y-0.5 active:scale-95 transition-all duration-200 ease-in-out">
                Login
            </button>
        </form>

        <p class="mt-6 text-center text-gray-700">Don't have an account? <a href="{{ route('register') }}" class="text-[#4167B1] font-bold hover:underline hover:text-[#345391] transition-colors">Register</a></p>
        
        <div class="mt-4 text-center">
             <a href="{{ route('home') }}" class="text-sm text-gray-700 hover:text-gray-900 font-bold transition hover:underline">&larr; Back to Home</a>
        </div>
    </div>
</body>

</html>