<!DOCTYPE html>
<html lang="en">
<head>
    <title>Manage Posts - Admin</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" />
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>body { font-family: 'Poppins', sans-serif; }</style>
</head>
<body class="bg-[#F0F4F8] min-h-screen flex">

    <aside class="w-64 bg-[#4167B1] text-white hidden md:flex flex-col h-screen sticky top-0">
        <div class="p-6 text-2xl font-bold tracking-wide">
            DevBlog <span class="text-xs bg-white/20 px-2 py-1 rounded ml-1 font-normal align-middle">ADMIN</span>
        </div>
        <nav class="flex-1 px-4 space-y-2 mt-4">
            <a href="{{ route('admin.dashboard') }}" class="block px-4 py-3 opacity-80 hover:bg-white/10 rounded-xl transition flex items-center gap-3">
                <i class="fa-solid fa-chart-line w-5"></i> Dashboard
            </a>
            <a href="{{ route('admin.users') }}" class="block px-4 py-3 opacity-80 hover:bg-white/10 rounded-xl transition flex items-center gap-3">
                <i class="fa-solid fa-users w-5"></i> Users
            </a>
            <a href="{{ route('admin.posts') }}" class="block px-4 py-3 bg-white/10 font-bold rounded-xl transition flex items-center gap-3 shadow-sm">
                <i class="fa-solid fa-layer-group w-5"></i> Posts
            </a>
        </nav>
        <div class="p-4 border-t border-white/20">
            <a href="{{ route('home') }}" class="block px-4 py-2 hover:bg-white/10 rounded-lg transition text-sm flex items-center gap-2">
                Back to Main Site
            </a>
        </div>
    </aside>

    <main class="flex-1 p-8 overflow-y-auto">
        <div class="flex justify-between items-center mb-8">
            <h1 class="text-3xl font-bold text-gray-800">Post Management</h1>
            <div class="text-sm text-gray-500">
                Total Posts: <span class="font-bold text-gray-800">{{ $posts->count() }}</span>
            </div>
        </div>

        @if(session('success'))
            <div class="bg-green-100 border border-green-200 text-green-700 px-4 py-3 rounded-xl mb-6 flex items-center gap-2 shadow-sm">
                <i class="fa-solid fa-circle-check"></i> {{ session('success') }}
            </div>
        @endif

        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
            <table class="w-full text-left">
                <thead class="bg-gray-50 text-gray-500 uppercase font-bold text-xs border-b border-gray-100">
                    <tr>
                        <th class="p-5 w-1/3">Title</th>
                        <th class="p-5">Author</th>
                        <th class="p-5">Status</th>
                        <th class="p-5">Published</th>
                        <th class="p-5 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @foreach($posts as $post)
                    <tr class="hover:bg-gray-50 transition duration-150">
                        <td class="p-5 align-top">
                            <p class="font-bold text-gray-800 mb-1 line-clamp-1" title="{{ $post->title }}">{{ $post->title }}</p>
                            <p class="text-xs text-gray-400 line-clamp-2">{{ Str::limit(html_entity_decode(strip_tags($post->body)), 80) }}</p>
                        </td>
                        
                        <td class="p-5 align-top">
                            <div class="flex items-center gap-3">
                                @if($post->user->getFirstMediaUrl('avatar'))
                                    <img src="{{ $post->user->getFirstMediaUrl('avatar') }}" class="w-8 h-8 rounded-full object-cover border border-gray-200">
                                @else
                                    <div class="w-8 h-8 rounded-full bg-blue-50 flex items-center justify-center text-[#4167B1] font-bold text-xs border border-blue-100">
                                        {{ substr($post->user->name, 0, 1) }}
                                    </div>
                                @endif
                                <div class="text-sm font-medium text-gray-700">{{ $post->user->name }}</div>
                            </div>
                        </td>

                        <td class="p-5 align-top">
                            @if($post->is_public)
                                <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-xs font-bold bg-green-50 text-green-600 border border-green-100">
                                    <span class="w-1.5 h-1.5 rounded-full bg-green-500"></span> Public
                                </span>
                            @else
                                <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-xs font-bold bg-gray-100 text-gray-500 border border-gray-200">
                                    <span class="w-1.5 h-1.5 rounded-full bg-gray-400"></span> Private
                                </span>
                            @endif
                        </td>

                        <td class="p-5 align-top text-sm text-gray-500">
                            {{ $post->published_at->format('M d, Y') }}
                            <div class="text-xs text-gray-400 mt-0.5">{{ $post->published_at->format('h:i A') }}</div>
                        </td>

                        <td class="p-5 align-top text-right">
                            <div class="flex justify-end gap-2">
                                <a href="{{ route('posts.show', $post) }}" target="_blank" class="p-2 text-gray-400 hover:text-[#4167B1] hover:bg-blue-50 rounded-lg transition" title="View Post">
                                    <i class="fa-solid fa-eye"></i>
                                </a>

                                <form action="{{ route('admin.posts.toggle', $post) }}" method="POST">
                                    @csrf @method('PATCH')
                                    <button class="p-2 rounded-lg transition {{ $post->is_public ? 'text-yellow-500 hover:bg-yellow-50' : 'text-green-500 hover:bg-green-50' }}" 
                                            title="{{ $post->is_public ? 'Make Private' : 'Make Public' }}">
                                        @if($post->is_public)
                                            <i class="fa-solid fa-lock"></i>
                                        @else
                                            <i class="fa-solid fa-globe"></i>
                                        @endif
                                    </button>
                                </form>
                                
                                <form action="{{ route('admin.posts.delete', $post) }}" method="POST" onsubmit="return confirm('Are you sure you want to permanently delete this post?');">
                                    @csrf @method('DELETE')
                                    <button class="p-2 text-gray-400 hover:text-red-500 hover:bg-red-50 rounded-lg transition" title="Delete Post">
                                        <i class="fa-solid fa-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
            
            @if($posts->isEmpty())
                <div class="p-12 text-center text-gray-400 flex flex-col items-center">
                    <div class="bg-gray-50 p-4 rounded-full mb-3">
                        <i class="fa-regular fa-folder-open text-2xl"></i>
                    </div>
                    <p>No posts found in the system.</p>
                </div>
            @endif
        </div>
    </main>
</body>
</html>