<!DOCTYPE html>
<html lang="en">
<head>
    <title>Edit Profile - DevBlog</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" />
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <style>
        body { font-family: 'Poppins', sans-serif; }
        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .animate-fade-in-up {
            animation: fadeInUp 0.6s ease-out forwards;
        }
    </style>
</head>

<body class="bg-[#DEF0F9] min-h-screen p-10 flex items-center justify-center">

    <div class="w-full max-w-2xl bg-white/40 backdrop-blur-lg border border-white/30 p-8 rounded-2xl shadow-xl animate-fade-in-up">
        
        <div class="flex justify-between items-center mb-8">
            <h2 class="text-3xl font-bold text-gray-800 tracking-wide">My Profile</h2>
            <a href="{{ route('posts.index') }}" class="text-sm text-gray-600 hover:text-[#4167B1] font-bold transition flex items-center gap-2">
                <i class="fa-solid fa-arrow-left"></i> Back
            </a>
        </div>

        @if(session('success'))
            <div class="bg-green-100/80 border border-green-400 text-green-700 px-4 py-3 rounded-lg mb-6 shadow-sm flex items-center gap-2">
                <i class="fa-solid fa-circle-check"></i> {{ session('success') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="bg-red-100/80 border border-red-400 text-red-700 px-4 py-3 rounded-lg mb-6 shadow-sm">
                <ul class="list-disc pl-5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('profile.update') }}" method="POST" enctype="multipart/form-data">
            @csrf
            
            <div class="flex flex-col items-center mb-8">
                <div class="relative group">
                    @if($user->getFirstMediaUrl('avatar'))
                        <img src="{{ $user->getFirstMediaUrl('avatar') }}" class="w-32 h-32 rounded-full object-cover border-4 border-white shadow-md">
                    @else
                        <div class="w-32 h-32 rounded-full bg-[#E3F2FD] flex items-center justify-center text-[#4167B1] font-bold text-4xl border-4 border-white shadow-md">
                            {{ strtoupper(substr($user->name, 0, 1)) }}
                        </div>
                    @endif
                    
                    <div class="absolute bottom-0 right-0 bg-white p-2 rounded-full shadow-md border border-gray-200">
                        <i class="fa-solid fa-camera text-gray-500"></i>
                    </div>
                </div>
                
                </div>

            <div class="space-y-5">
                
                <div>
                    <label class="block text-gray-700 font-medium mb-2 ml-1">Update Avatar</label>
                    <input type="file" name="avatar" class="w-full px-4 py-2 border border-gray-200 rounded-lg bg-white/50 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-[#4167B1] file:text-white hover:file:bg-[#345391] transition cursor-pointer">
                </div>

                <div>
                    <label class="block text-gray-700 font-medium mb-2 ml-1">Full Name</label>
                    <input type="text" name="name" value="{{ old('name', $user->name) }}" class="w-full px-4 py-3 border border-gray-200 rounded-lg bg-white/50 focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#4167B1] transition-all" required>
                </div>

                <div>
                    <label class="block text-gray-700 font-medium mb-2 ml-1">Email Address <span class="text-xs text-gray-400 font-normal">(Cannot be changed)</span></label>
                    <div class="relative">
                        <input type="email" value="{{ $user->email }}" class="w-full px-4 py-3 border border-gray-200 rounded-lg bg-gray-100/50 text-gray-500 cursor-not-allowed" disabled>
                        <div class="absolute inset-y-0 right-0 flex items-center px-4 text-gray-400">
                            <i class="fa-solid fa-lock"></i>
                        </div>
                    </div>
                </div>

                <button type="submit" class="w-full bg-[#4167B1] text-white font-semibold py-3 rounded-lg hover:bg-[#345391] shadow-lg hover:shadow-xl hover:-translate-y-0.5 active:scale-95 transition-all duration-200 ease-in-out text-lg flex items-center justify-center gap-2">
                    <i class="fa-solid fa-check"></i> Update Profile
                </button>

            </div>
        </form>

        <div class="mt-8 pt-6 border-t border-white/40">
            <div class="flex justify-between items-center">
                <div>
                    <h3 class="text-lg font-bold text-gray-800">Password</h3>
                    <p class="text-sm text-gray-500">Enhance your account security</p>
                </div>
                <a href="{{ route('profile.password.edit') }}" class="px-5 py-2.5 border border-gray-300 rounded-lg text-gray-700 font-semibold hover:bg-gray-50 hover:text-[#4167B1] hover:border-[#4167B1] transition shadow-sm bg-white/50">
                    Change Password
                </a>
            </div>
        </div>

    </div>
</body>
</html>