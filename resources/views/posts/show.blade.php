<!DOCTYPE html>
<html lang="en">
<head>
    <title>{{ $post->title }} - DevBlog</title>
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
            <a href="{{ route('home') }}" class="text-2xl font-bold text-[#4167B1] tracking-tight hover:opacity-80 transition">DevBlog</a>
            
            <div class="flex items-center gap-4">
                <a href="{{ route('home') }}" class="text-gray-600 hover:text-[#4167B1] font-medium transition flex items-center gap-2">
                    <i class="fa-solid fa-arrow-left"></i> Back to Home
                </a>
                
                @auth
                    @if(Auth::id() === $post->user_id)
                        <a href="{{ route('posts.edit', $post) }}" class="bg-gray-100 hover:bg-gray-200 text-gray-600 px-4 py-2 rounded-lg font-medium transition">
                            Edit Post
                        </a>
                    @endif
                @endauth
            </div>
        </div>
    </nav>

    <div class="max-w-4xl mx-auto px-4">
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
            
            @if($post->getFirstMediaUrl('images'))
                <div class="w-full h-[400px] overflow-hidden relative">
                    <img src="{{ $post->getFirstMediaUrl('images') }}" class="w-full h-full object-cover">
                    <div class="absolute inset-0 bg-gradient-to-t from-black/50 to-transparent"></div>
                </div>
            @endif

            <div class="p-8 md:p-12">
                <div class="mb-8 border-b border-gray-100 pb-8">
                    <div class="flex gap-2 mb-4">
                        @if(!$post->is_public)
                            <span class="bg-gray-100 text-gray-600 px-3 py-1 rounded-full text-xs font-bold uppercase tracking-wide border border-gray-200 flex items-center gap-1">
                                <i class="fa-solid fa-lock"></i> Private
                            </span>
                        @else
                            <span class="bg-green-50 text-green-600 px-3 py-1 rounded-full text-xs font-bold uppercase tracking-wide border border-green-100 flex items-center gap-1">
                                <i class="fa-solid fa-earth-americas"></i> Public
                            </span>
                        @endif

                        <!--
                        <span class="bg-blue-50 text-[#4167B1] px-3 py-1 rounded-full text-xs font-bold uppercase tracking-wide border border-blue-100">
                            Article
                        </span>-->
                    </div>

                    <h1 class="text-4xl md:text-5xl font-bold text-gray-900 mb-6 leading-tight">{{ $post->title }}</h1>

                    <div class="flex items-center gap-4">
                        @if($post->user->getFirstMediaUrl('avatar'))
                            <img src="{{ $post->user->getFirstMediaUrl('avatar') }}" class="w-12 h-12 rounded-full object-cover border-2 border-white shadow-sm">
                        @else
                            <div class="w-12 h-12 rounded-full bg-[#E3F2FD] flex items-center justify-center text-[#4167B1] font-bold text-lg border-2 border-white shadow-sm">
                                {{ strtoupper(substr($post->user->name, 0, 1)) }}
                            </div>
                        @endif
                        
                        <div>
                            <p class="font-bold text-gray-900 text-lg leading-none">{{ $post->user->name }}</p>
                            <p class="text-gray-500 text-sm mt-1">Published on {{ $post->published_at->format('F d, Y') }}</p>
                        </div>
                    </div>
                </div>

                <div class="prose max-w-none text-gray-700 text-lg leading-relaxed 
                            [&>p]:mb-4 [&>h2]:text-2xl [&>h2]:font-bold [&>h2]:mb-2 [&>h3]:text-xl [&>h3]:font-bold [&>ul]:list-disc [&>ul]:pl-5 [&>ol]:list-decimal [&>ol]:pl-5 [&>strong]:text-gray-900">
                    {!! $post->body !!}
                </div>
                <!--
                <div class="mt-12 pt-8 border-t border-gray-100">
                    <h3 class="font-bold text-gray-900 mb-4">Share this post</h3>
                    <div class="flex gap-2">
                        <button class="w-10 h-10 rounded-full bg-blue-600 text-white flex items-center justify-center hover:bg-blue-700 transition"><i class="fa-brands fa-facebook-f"></i></button>
                        <button class="w-10 h-10 rounded-full bg-sky-500 text-white flex items-center justify-center hover:bg-sky-600 transition"><i class="fa-brands fa-twitter"></i></button>
                        <button class="w-10 h-10 rounded-full bg-gray-800 text-white flex items-center justify-center hover:bg-gray-900 transition"><i class="fa-solid fa-link"></i></button>
                    </div>
                </div>-->
            </div>
        </div>
    </div>

</body>
</html>