<!DOCTYPE html>
<html lang="en">
<head>
    <title>Dashboard - DevBlog</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" />
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Poppins', sans-serif; }
    </style>
</head>

<body class="bg-[#DEF0F9] min-h-screen pb-10">
    
    <nav class="bg-white/80 backdrop-blur-md shadow-sm sticky top-0 z-50 px-6 py-3 mb-8">
        <div class="max-w-4xl mx-auto flex justify-between items-center">
            <a href="{{ route('home') }}" class="text-2xl font-bold text-[#4167B1] tracking-tight">DevBlog</a>
            
            <div class="flex items-center gap-3">
                <a href="{{ route('home') }}" class="px-4 py-2 text-gray-600 hover:text-[#4167B1] font-medium transition">Home</a>
                
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="px-4 py-2 text-red-500 hover:bg-red-50 rounded-lg font-medium transition border border-transparent hover:border-red-100">
                        Logout
                    </button>
                </form>
            </div>
        </div>
    </nav>

    <div class="max-w-4xl mx-auto px-4">
        
        <div class="bg-white rounded-2xl shadow-sm overflow-hidden mb-6">
            <div class="h-40 bg-gradient-to-r from-[#4167B1] to-[#85D8CE]"></div>
            
            <div class="px-8 pb-6 relative">
                <div class="flex flex-col sm:flex-row items-center sm:items-end -mt-12 mb-4">
                    <div class="relative">
                        @if(Auth::user()->getFirstMediaUrl('avatar'))
                            <img src="{{ Auth::user()->getFirstMediaUrl('avatar') }}" class="w-32 h-32 rounded-full object-cover border-4 border-white shadow-md">
                        @else
                            <div class="w-32 h-32 rounded-full bg-[#E3F2FD] flex items-center justify-center text-[#4167B1] font-bold text-4xl border-4 border-white shadow-md">
                                {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                            </div>
                        @endif
                        
                        <a href="{{ route('profile.edit') }}" class="absolute bottom-1 right-1 bg-white text-gray-600 p-2 rounded-full shadow-sm hover:text-[#4167B1] transition border border-gray-100">
                            <i class="fa-solid fa-camera text-sm"></i>
                        </a>
                    </div>

                    <div class="mt-4 sm:mt-0 sm:ml-5 text-center sm:text-left flex-1">
                        <h1 class="text-3xl font-bold text-gray-900">{{ Auth::user()->name }}</h1>
                        <p class="text-gray-500">{{ Auth::user()->email }}</p>
                    </div>

                    <div class="mt-4 sm:mt-0">
                        <a href="{{ route('profile.edit') }}" class="bg-gray-100 hover:bg-gray-200 text-gray-700 px-5 py-2 rounded-lg font-medium transition flex items-center gap-2">
                            <i class="fa-solid fa-pen"></i> Edit Profile
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-2xl shadow-sm p-4 mb-6 flex items-center gap-4">
            @if(Auth::user()->getFirstMediaUrl('avatar'))
                <img src="{{ Auth::user()->getFirstMediaUrl('avatar') }}" class="w-10 h-10 rounded-full object-cover">
            @else
                <div class="w-10 h-10 rounded-full bg-[#E3F2FD] flex items-center justify-center text-[#4167B1] font-bold">
                    {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                </div>
            @endif
            
            <a href="{{ route('posts.create') }}" class="flex-1 bg-gray-50 hover:bg-gray-100 text-gray-500 py-3 px-5 rounded-full text-left transition cursor-pointer">
                What's on your mind, {{ Auth::user()->name }}?
            </a>
        </div>

        @if(session('success'))
            <div class="bg-green-100/80 border border-green-200 text-green-700 p-4 rounded-xl mb-6 flex items-center gap-2">
                <i class="fa-solid fa-circle-check"></i> {{ session('success') }}
            </div>
        @endif

        <div class="space-y-6">
            @foreach($posts as $post)
            <div class="bg-white rounded-2xl shadow-sm p-6 border border-gray-100 hover:shadow-md transition">
                
                <div class="flex justify-between items-start mb-4">
                    <div class="flex gap-3">
                        @if($post->user->getFirstMediaUrl('avatar'))
                            <img src="{{ $post->user->getFirstMediaUrl('avatar') }}" class="w-10 h-10 rounded-full object-cover">
                        @else
                            <div class="w-10 h-10 rounded-full bg-[#E3F2FD] flex items-center justify-center text-[#4167B1] font-bold">
                                {{ strtoupper(substr($post->user->name, 0, 1)) }}
                            </div>
                        @endif
                        
                        <div>
                            <h3 class="font-bold text-gray-900 text-sm">{{ $post->user->name }}</h3>
                            <div class="text-xs text-gray-500 flex items-center gap-2 mt-0.5">
                                <span>{{ $post->published_at->format('d M Y') }}</span>
                                <span class="text-gray-300">&bull;</span>
                                @if($post->is_public)
                                    <span class="flex items-center gap-1 bg-green-50 text-green-600 px-1.5 py-0.5 rounded text-[10px] font-bold uppercase tracking-wide border border-green-100">
                                        <i class="fa-solid fa-earth-americas"></i> Public
                                    </span>
                                @else
                                    <span class="flex items-center gap-1 bg-gray-100 text-gray-600 px-1.5 py-0.5 rounded text-[10px] font-bold uppercase tracking-wide border border-gray-200">
                                        <i class="fa-solid fa-lock"></i> Private
                                    </span>
                                @endif
                            </div>
                        </div>
                    </div>

                    <div class="flex items-center gap-2">
                        <a href="{{ route('posts.edit', $post) }}" class="p-2 text-gray-400 hover:text-[#4167B1] hover:bg-blue-50 rounded-full transition" title="Edit">
                            <i class="fa-solid fa-pen"></i>
                        </a>
                        <form action="{{ route('posts.destroy', $post) }}" method="POST" onsubmit="return confirm('Delete this post?');">
                            @csrf @method('DELETE')
                            <button type="submit" class="p-2 text-gray-400 hover:text-red-500 hover:bg-red-50 rounded-full transition" title="Delete">
                                <i class="fa-solid fa-trash"></i>
                            </button>
                        </form>
                    </div>
                </div>

                <h2 class="text-xl font-bold text-gray-900 mb-2">{{ $post->title }}</h2>
                
                <p class="text-gray-700 leading-relaxed mb-4">{{ Str::limit(html_entity_decode(strip_tags($post->body)), 150) }}</p>

                @if($post->getFirstMediaUrl('images'))
                    <div class="mb-4 rounded-xl overflow-hidden border border-gray-100">
                        <img src="{{ $post->getFirstMediaUrl('images') }}" class="w-full h-auto object-cover max-h-[500px]">
                    </div>
                @endif

                <div class="pt-4 border-t border-gray-100 mt-4">
                    <a href="{{ route('posts.show', $post) }}" class="w-full block text-center py-2 bg-gray-50 hover:bg-gray-100 rounded-lg text-gray-600 font-medium transition">
                        View Full Post
                    </a>
                </div>

            </div>
            @endforeach

            @if($posts->isEmpty())
                <div class="bg-white rounded-2xl shadow-sm p-12 text-center">
                    <div class="bg-gray-50 w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-4 text-gray-400 text-2xl">
                        <i class="fa-regular fa-file-lines"></i>
                    </div>
                    <h3 class="text-lg font-bold text-gray-900">No posts yet</h3>
                    <p class="text-gray-500 mb-6">Share your first update with the world!</p>
                    <a href="{{ route('posts.create') }}" class="inline-block bg-[#4167B1] hover:bg-[#345391] text-white px-6 py-2.5 rounded-full font-semibold transition shadow-md">
                        Create Post
                    </a>
                </div>
            @endif
        </div>
    </div>
</body>
</html>