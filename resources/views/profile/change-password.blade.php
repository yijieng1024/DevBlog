<!DOCTYPE html>
<html lang="en">
<head>
    <title>Change Password - DevBlog</title>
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

    <div class="w-full max-w-xl bg-white/40 backdrop-blur-lg border border-white/30 p-8 rounded-2xl shadow-xl animate-fade-in-up">
        
        <div class="flex justify-between items-center mb-8">
            <h2 class="text-2xl font-bold text-gray-800 tracking-wide">Change Password</h2>
            <a href="{{ route('profile.edit') }}" class="text-sm text-gray-600 hover:text-[#4167B1] font-bold transition flex items-center gap-2">
                <i class="fa-solid fa-arrow-left"></i> Back to Profile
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

        <form action="{{ route('profile.password.update') }}" method="POST">
            @csrf
            @method('PUT')

            <div class="space-y-5">
                
                <div>
                    <label class="block text-gray-700 font-medium mb-2 ml-1">Current Password</label>
                    <div class="relative">
                        <input type="password" name="current_password" id="current_password" class="w-full px-4 py-3 border border-gray-200 rounded-lg bg-white/50 focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#4167B1] transition-all pr-10" required>
                        
                        <button type="button" onclick="togglePassword('current_password', 'icon_current')" class="absolute inset-y-0 right-0 flex items-center px-4 text-gray-400 hover:text-[#4167B1] focus:outline-none">
                            <i id="icon_current" class="fa-solid fa-eye"></i>
                        </button>
                    </div>
                </div>

                <div>
                    <label class="block text-gray-700 font-medium mb-2 ml-1">New Password</label>
                    <div class="relative">
                        <input type="password" name="password" id="password" class="w-full px-4 py-3 border border-gray-200 rounded-lg bg-white/50 focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#4167B1] transition-all pr-10" required>
                        
                        <button type="button" onclick="togglePassword('password', 'icon_new')" class="absolute inset-y-0 right-0 flex items-center px-4 text-gray-400 hover:text-[#4167B1] focus:outline-none">
                            <i id="icon_new" class="fa-solid fa-eye"></i>
                        </button>
                    </div>
                </div>

                <div>
                    <label class="block text-gray-700 font-medium mb-2 ml-1">Confirm New Password</label>
                    <div class="relative">
                        <input type="password" name="password_confirmation" id="password_confirmation" class="w-full px-4 py-3 border border-gray-200 rounded-lg bg-white/50 focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#4167B1] transition-all pr-10" required>
                        
                        <button type="button" onclick="togglePassword('password_confirmation', 'icon_confirm')" class="absolute inset-y-0 right-0 flex items-center px-4 text-gray-400 hover:text-[#4167B1] focus:outline-none">
                            <i id="icon_confirm" class="fa-solid fa-eye"></i>
                        </button>
                    </div>
                </div>

                <button type="submit" class="w-full bg-[#4167B1] text-white font-semibold py-3 rounded-lg hover:bg-[#345391] shadow-lg hover:shadow-xl hover:-translate-y-0.5 active:scale-95 transition-all duration-200 ease-in-out text-lg flex items-center justify-center gap-2">
                    <i class="fa-solid fa-shield-halved"></i> Update Password
                </button>

            </div>
        </form>
    </div>

    <script>
        function togglePassword(inputId, iconId) {
            const input = document.getElementById(inputId);
            const icon = document.getElementById(iconId);

            if (input.type === "password") {
                input.type = "text";
                icon.classList.remove("fa-eye");
                icon.classList.add("fa-eye-slash");
            } else {
                input.type = "password";
                icon.classList.remove("fa-eye-slash");
                icon.classList.add("fa-eye");
            }
        }
    </script>
</body>
</html>