<!DOCTYPE html>
<html lang="en">

<head>
    <title>DevBlog - Home</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" />
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Poppins', sans-serif;
        }
    </style>
</head>

<body class="bg-[#DEF0F9] min-h-screen pb-10">

    <nav class="bg-white/80 backdrop-blur-md shadow-sm sticky top-0 z-50 px-6 py-3 mb-8">
        <div class="max-w-4xl mx-auto flex justify-between items-center">
            <a href="{{ route('home') }}" class="text-2xl font-bold text-[#4167B1] tracking-tight hover:opacity-80 transition">DevBlog</a>

            <div class="flex items-center gap-4">
                @auth
                <div class="relative">
                    <button onclick="toggleDropdown()" class="flex items-center gap-2 focus:outline-none transition transform hover:scale-105">
                        @if(Auth::user()->getFirstMediaUrl('avatar'))
                        <img src="{{ Auth::user()->getFirstMediaUrl('avatar') }}" class="w-10 h-10 rounded-full object-cover border-2 border-white shadow-sm">
                        @else
                        <div class="w-10 h-10 rounded-full bg-[#E3F2FD] flex items-center justify-center text-[#4167B1] font-bold text-sm border-2 border-white shadow-sm">
                            {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                        </div>
                        @endif
                        <i class="fa-solid fa-chevron-down text-gray-400 text-xs"></i>
                    </button>

                    <div id="userDropdown" class="hidden absolute right-0 mt-3 w-56 bg-white rounded-xl shadow-xl border border-gray-100 overflow-hidden z-50 animate-fade-in-up">
                        <div class="px-4 py-3 border-b border-gray-50 bg-gray-50/50">
                            <p class="text-xs text-gray-500 uppercase font-bold tracking-wider">Signed in as</p>
                            <p class="text-sm font-bold text-gray-900 truncate">{{ Auth::user()->name }}</p>
                        </div>

                        <a href="{{ route('posts.index') }}" class="block px-4 py-3 text-gray-700 hover:bg-blue-50 hover:text-[#4167B1] transition flex items-center gap-3">
                            <i class="fa-solid fa-gauge-high text-gray-400"></i> Dashboard
                        </a>

                        <a href="{{ route('profile.edit') }}" class="block px-4 py-3 text-gray-700 hover:bg-blue-50 hover:text-[#4167B1] transition flex items-center gap-3">
                            <i class="fa-solid fa-user-gear text-gray-400"></i> Profile Settings
                        </a>

                        @if(Auth::user()->is_admin)
                        <a href="{{ route('admin.dashboard') }}" class="block px-4 py-3 text-purple-600 bg-purple-50 hover:bg-purple-100 transition flex items-center gap-3 font-bold border-b border-purple-100">
                            <i class="fa-solid fa-sliders"></i> Admin Panel
                        </a>
                        @endif

                        <div class="border-t border-gray-100"></div>

                        <form action="{{ route('logout') }}" method="POST">
                            @csrf
                            <button type="submit" class="w-full text-left px-4 py-3 text-red-500 hover:bg-red-50 transition flex items-center gap-3">
                                <i class="fa-solid fa-right-from-bracket"></i> Logout
                            </button>
                        </form>
                    </div>
                </div>

                @else
                <a href="{{ route('login') }}" class="text-gray-600 hover:text-[#4167B1] font-medium transition">Login</a>
                <a href="{{ route('register') }}" class="bg-[#4167B1] hover:bg-[#345391] text-white px-5 py-2 rounded-full font-medium shadow-md transition">Get Started</a>
                @endauth
            </div>
        </div>
    </nav>

    <div class="max-w-4xl mx-auto px-4">

        @auth
        <div class="bg-white rounded-2xl shadow-sm p-4 mb-8 flex items-center gap-4 border border-gray-100">
            @if(Auth::user()->getFirstMediaUrl('avatar'))
            <img src="{{ Auth::user()->getFirstMediaUrl('avatar') }}" class="w-10 h-10 rounded-full object-cover">
            @else
            <div class="w-10 h-10 rounded-full bg-[#E3F2FD] flex items-center justify-center text-[#4167B1] font-bold">
                {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
            </div>
            @endif

            <a href="{{ route('posts.create') }}" class="flex-1 bg-gray-50 hover:bg-gray-100 text-gray-500 py-3 px-5 rounded-full text-left transition cursor-pointer border border-transparent hover:border-gray-200">
                What's on your mind, {{ Auth::user()->name }}?
            </a>
        </div>
        @endauth

        <div class="space-y-6">
            @foreach($posts as $post)
            <div class="bg-white rounded-2xl shadow-sm p-6 border border-gray-100 hover:shadow-md transition duration-300">

                <div class="flex items-center gap-3 mb-4">
                    @if($post->user->getFirstMediaUrl('avatar'))
                    <img src="{{ $post->user->getFirstMediaUrl('avatar') }}" class="w-10 h-10 rounded-full object-cover">
                    @else
                    <div class="w-10 h-10 rounded-full bg-[#E3F2FD] flex items-center justify-center text-[#4167B1] font-bold">
                        {{ strtoupper(substr($post->user->name, 0, 1)) }}
                    </div>
                    @endif

                    <div>
                        <h3 class="font-bold text-gray-900 text-sm">{{ $post->user->name }}</h3>
                        <p class="text-xs text-gray-500">Published on {{ $post->published_at->format('d M Y') }}</p>
                    </div>
                </div>

                <h2 class="text-xl font-bold text-gray-900 mb-2 hover:text-[#4167B1] transition">
                    <a href="{{ route('posts.show', $post) }}">{{ $post->title }}</a>
                </h2>

                <!-- <p class="text-gray-700 leading-relaxed mb-4">{{ Str::limit($post->body, 150) }}</p>-->

                @if($post->getFirstMediaUrl('images'))
                <div class="mb-5 rounded-xl overflow-hidden border border-gray-100">
                    <img src="{{ $post->getFirstMediaUrl('images') }}" class="w-full h-64 object-cover hover:scale-105 transition duration-500">
                </div>
                @endif

                <div class="pt-4 border-t border-gray-100">
                    <a href="{{ route('posts.show', $post) }}" class="w-full block text-center py-2 bg-gray-50 hover:bg-gray-100 rounded-lg text-gray-600 font-medium transition">
                        Read Full Article
                    </a>
                </div>

            </div>
            @endforeach

            @if($posts->isEmpty())
            <div class="bg-white rounded-2xl shadow-sm p-12 text-center">
                <div class="bg-gray-50 w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-4 text-gray-400 text-2xl">
                    <i class="fa-regular fa-newspaper"></i>
                </div>
                <h3 class="text-lg font-bold text-gray-900">No public posts yet</h3>
                <p class="text-gray-500 mb-6">Be the first to share something amazing!</p>
                @auth
                <a href="{{ route('posts.create') }}" class="inline-block bg-[#4167B1] hover:bg-[#345391] text-white px-6 py-2.5 rounded-full font-semibold transition shadow-md">
                    Create Post
                </a>
                @else
                <a href="{{ route('register') }}" class="inline-block bg-[#4167B1] hover:bg-[#345391] text-white px-6 py-2.5 rounded-full font-semibold transition shadow-md">
                    Get Started
                </a>
                @endauth
            </div>
            @endif
        </div>
    </div>

    <script>
        function toggleDropdown() {
            const menu = document.getElementById('userDropdown');
            menu.classList.toggle('hidden');
        }

        window.onclick = function(event) {
            if (!event.target.closest('button') && !event.target.closest('#userDropdown')) {
                const menu = document.getElementById('userDropdown');
                if (!menu.classList.contains('hidden')) {
                    menu.classList.add('hidden');
                }
            }
        }
    </script>
</body>

</html>