<!DOCTYPE html>
<html lang="en">
<head>
    <title>Admin Dashboard</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" />
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>body { font-family: 'Poppins', sans-serif; }</style>
</head>
<body class="bg-[#F0F4F8] min-h-screen flex">

    <aside class="w-64 bg-[#4167B1] text-white hidden md:flex flex-col">
        <div class="p-6 text-2xl font-bold tracking-wide">
            DevBlog <span class="text-xs bg-white/20 px-2 py-1 rounded">ADMIN</span>
        </div>
        <nav class="flex-1 px-4 space-y-2 mt-4">
            <a href="{{ route('admin.dashboard') }}" class="block px-4 py-3 bg-white/10 rounded-xl font-bold">
                <i class="fa-solid fa-chart-line w-6"></i> Dashboard
            </a>
            <a href="{{ route('admin.users') }}" class="block px-4 py-3 hover:bg-white/10 rounded-xl transition opacity-80 hover:opacity-100">
                <i class="fa-solid fa-users w-6"></i> Users
            </a>
            <a href="{{ route('admin.posts') }}" class="block px-4 py-3 hover:bg-white/10 rounded-xl transition opacity-80 hover:opacity-100">
                <i class="fa-solid fa-layer-group w-6"></i> Posts
            </a>
        </nav>
        <div class="p-4 border-t border-white/20">
            <a href="{{ route('home') }}" class="block px-4 py-2 hover:bg-white/10 rounded-lg transition text-sm">
                Back to Main Site
            </a>
        </div>
    </aside>

    <main class="flex-1 p-8 overflow-y-auto">
        <h1 class="text-3xl font-bold text-gray-800 mb-8">Dashboard Overview</h1>

        <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
            <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100">
                <div class="text-gray-500 text-sm font-bold uppercase mb-1">Total Users</div>
                <div class="text-3xl font-bold text-[#4167B1]">{{ $totalUsers }}</div>
            </div>
            <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100">
                <div class="text-gray-500 text-sm font-bold uppercase mb-1">Total Posts</div>
                <div class="text-3xl font-bold text-green-600">{{ $totalPosts }}</div>
            </div>
            <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100">
                <div class="text-gray-500 text-sm font-bold uppercase mb-1">Public</div>
                <div class="text-3xl font-bold text-blue-500">{{ $publicPosts }}</div>
            </div>
            <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100">
                <div class="text-gray-500 text-sm font-bold uppercase mb-1">Private</div>
                <div class="text-3xl font-bold text-gray-500">{{ $privatePosts }}</div>
            </div>
        </div>

        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
            <div class="p-6 border-b border-gray-100">
                <h2 class="text-xl font-bold text-gray-800">Recent Post Activity</h2>
            </div>
            <table class="w-full text-left">
                <thead class="bg-gray-50 text-gray-500 text-xs uppercase font-bold">
                    <tr>
                        <th class="p-4">Post Title</th>
                        <th class="p-4">Author</th>
                        <th class="p-4">Date</th>
                        <th class="p-4">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @foreach($latestPosts as $post)
                    <tr class="hover:bg-gray-50">
                        <td class="p-4 font-medium text-gray-800">{{ Str::limit($post->title, 30) }}</td>
                        <td class="p-4">{{ $post->user->name }}</td>
                        <td class="p-4 text-gray-500 text-sm">{{ $post->created_at->diffForHumans() }}</td>
                        <td class="p-4">
                            <span class="px-2 py-1 rounded text-xs font-bold {{ $post->is_public ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-600' }}">
                                {{ $post->is_public ? 'Public' : 'Private' }}
                            </span>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </main>
</body>
</html>