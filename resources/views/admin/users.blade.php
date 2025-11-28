<!DOCTYPE html>
<html lang="en">
<head>
    <title>Manage Users - Admin</title>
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
            <a href="{{ route('admin.users') }}" class="block px-4 py-3 bg-white/10 font-bold rounded-xl transition flex items-center gap-3 shadow-sm">
                <i class="fa-solid fa-users w-5"></i> Users
            </a>
            <a href="{{ route('admin.posts') }}" class="block px-4 py-3 opacity-80 hover:bg-white/10 rounded-xl transition flex items-center gap-3">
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
            <h1 class="text-3xl font-bold text-gray-800">User Management</h1>
            <div class="text-sm text-gray-500">
                Total Users: <span class="font-bold text-gray-800">{{ $users->count() }}</span>
            </div>
        </div>
        
        @if(session('success'))
            <div class="bg-green-100 border border-green-200 text-green-700 px-4 py-3 rounded-xl mb-6 flex items-center gap-2 shadow-sm">
                <i class="fa-solid fa-circle-check"></i> {{ session('success') }}
            </div>
        @endif
        @if(session('error'))
            <div class="bg-red-100 border border-red-200 text-red-700 px-4 py-3 rounded-xl mb-6 flex items-center gap-2 shadow-sm">
                <i class="fa-solid fa-circle-xmark"></i> {{ session('error') }}
            </div>
        @endif

        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
            <table class="w-full text-left">
                <thead class="bg-gray-50 text-gray-500 uppercase font-bold text-xs border-b border-gray-100">
                    <tr>
                        <th class="p-5 w-1/3">User Profile</th>
                        <th class="p-5">Email Address</th>
                        <th class="p-5">Role</th>
                        <th class="p-5">Joined Date</th>
                        <th class="p-5 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @foreach($users as $user)
                    <tr class="hover:bg-gray-50 transition duration-150">
                        
                        <td class="p-5 align-middle">
                            <div class="flex items-center gap-3">
                                @if($user->getFirstMediaUrl('avatar'))
                                    <img src="{{ $user->getFirstMediaUrl('avatar') }}" class="w-10 h-10 rounded-full object-cover border border-gray-200">
                                @else
                                    <div class="w-10 h-10 rounded-full bg-blue-50 flex items-center justify-center text-[#4167B1] font-bold text-sm border border-blue-100">
                                        {{ substr($user->name, 0, 1) }}
                                    </div>
                                @endif
                                <div>
                                    <p class="font-bold text-gray-800">{{ $user->name }}</p>
                                    <p class="text-xs text-gray-400">ID: #{{ $user->id }}</p>
                                </div>
                            </div>
                        </td>

                        <td class="p-5 align-middle text-gray-600 font-medium">
                            {{ $user->email }}
                        </td>

                        <td class="p-5 align-middle">
                            @if($user->is_admin)
                                <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-xs font-bold bg-purple-100 text-purple-700 border border-purple-200">
                                    <i class="fa-solid fa-shield-halved text-[10px]"></i> Admin
                                </span>
                            @else
                                <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-xs font-bold bg-gray-100 text-gray-600 border border-gray-200">
                                    User
                                </span>
                            @endif
                        </td>

                        <td class="p-5 align-middle text-sm text-gray-500">
                            {{ $user->created_at->format('d M Y') }}
                        </td>

                        <td class="p-5 align-middle text-right">
                            <div class="flex justify-end items-center gap-2">
                                
                                @if(Auth::id() !== $user->id)
                                    
                                    <form action="{{ route('admin.users.toggle', $user) }}" method="POST">
                                        @csrf @method('PATCH')
                                        @if($user->is_admin)
                                            <button class="px-3 py-1.5 bg-yellow-50 text-yellow-600 hover:bg-yellow-100 border border-yellow-200 rounded-lg text-xs font-bold transition flex items-center gap-1" title="Remove Admin Rights">
                                                <i class="fa-solid fa-user-minus"></i> Demote
                                            </button>
                                        @else
                                            <button class="px-3 py-1.5 bg-blue-50 text-blue-600 hover:bg-blue-100 border border-blue-200 rounded-lg text-xs font-bold transition flex items-center gap-1" title="Promote to Admin">
                                                <i class="fa-solid fa-user-plus"></i> Promote
                                            </button>
                                        @endif
                                    </form>

                                    @if(!$user->is_admin)
                                        <form action="{{ route('admin.users.delete', $user) }}" method="POST" onsubmit="return confirm('WARNING: Delete this user?\n\nThis will permanently remove:\n- Their Account\n- All their Posts\n- All their Images');">
                                            @csrf @method('DELETE')
                                            <button class="px-3 py-1.5 bg-white border border-red-200 text-red-500 hover:bg-red-50 hover:text-red-700 hover:border-red-300 rounded-lg text-xs font-bold transition flex items-center gap-1">
                                                <i class="fa-solid fa-trash"></i>
                                            </button>
                                        </form>
                                    @else
                                        <button disabled class="px-3 py-1.5 bg-gray-50 border border-gray-100 text-gray-300 rounded-lg text-xs font-bold cursor-not-allowed">
                                            <i class="fa-solid fa-trash"></i>
                                        </button>
                                    @endif

                                @else
                                    <span class="text-xs font-medium text-gray-400 italic">Current Session</span>
                                @endif
                            </div>
                        </td>

                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </main>
</body>
</html>