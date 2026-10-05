<!DOCTYPE html>
<html lang="en">
<head>
    <title>Edit Post - DevBlog</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" />
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.ckeditor.com/ckeditor5/39.0.1/classic/ckeditor.js"></script>

    <style>
        body { font-family: 'Poppins', sans-serif; }
        @keyframes fadeInUp { from { opacity: 0; transform: translateY(20px); } to { opacity: 1; transform: translateY(0); } }
        .animate-fade-in-up { animation: fadeInUp 0.6s ease-out forwards; }
        
        .ck-editor__editable_inline {
            min-height: 200px;
            background-color: rgba(255, 255, 255, 0.5) !important;
            backdrop-filter: blur(10px);
            border-bottom-left-radius: 0.5rem !important;
            border-bottom-right-radius: 0.5rem !important;
        }
        .ck-toolbar {
            border-top-left-radius: 0.5rem !important;
            border-top-right-radius: 0.5rem !important;
            background-color: #f3f4f6 !important;
        }
    </style>
</head>

<body class="bg-[#DEF0F9] min-h-screen p-10 flex items-center justify-center">

    <div class="w-full max-w-3xl bg-white/40 backdrop-blur-lg border border-white/30 p-8 rounded-2xl shadow-xl animate-fade-in-up">
        
        <div class="flex justify-between items-center mb-8">
            <h2 class="text-3xl font-bold text-gray-800 tracking-wide">Edit Post</h2>
            <a href="{{ route('posts.index') }}" class="text-sm text-gray-600 hover:text-[#4167B1] font-bold transition flex items-center gap-2">
                <i class="fa-solid fa-arrow-left"></i> Back to Dashboard
            </a>
        </div>

        @if ($errors->any())
            <div class="bg-red-100/80 border border-red-400 text-red-700 px-4 py-3 rounded-lg mb-6 shadow-sm">
                <ul class="list-disc pl-5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
        
        <form action="{{ route('posts.update', $post) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            
            <div class="mb-5">
                <label class="block text-gray-700 font-medium mb-2 ml-1">Title</label>
                <input type="text" name="title" value="{{ $post->title }}" class="w-full px-4 py-3 border border-gray-200 rounded-lg bg-white/50 focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#4167B1] transition-all" required>
            </div>

            <div class="mb-5">
                <label class="block text-gray-700 font-medium mb-2 ml-1">Content</label>
                <textarea name="body" id="editor">{{ $post->body }}</textarea>
            </div>

            <div class="mb-5">
                <label class="block text-gray-700 font-medium mb-2 ml-1">Visibility</label>
                <div class="relative">
                    <select name="is_public" class="w-full px-4 py-3 border border-gray-200 rounded-lg bg-white/50 focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#4167B1] transition-all appearance-none cursor-pointer">
                        <option value="1" {{ $post->is_public ? 'selected' : '' }}>Public (Everyone can see)</option>
                        <option value="0" {{ !$post->is_public ? 'selected' : '' }}>Private (Only me)</option>
                    </select>
                    <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-4 text-gray-600">
                        <i class="fa-solid fa-chevron-down text-xs"></i>
                    </div>
                </div>
            </div>

            @if($post->getFirstMediaUrl('images'))
                <div class="mb-5 p-4 bg-white/50 rounded-lg border border-gray-100">
                    <label class="block text-gray-700 font-medium mb-2">Current Image</label>
                    <img src="{{ $post->getFirstMediaUrl('images') }}" class="h-40 rounded-lg border-2 border-white shadow-md object-cover">
                </div>
            @endif

            <div class="mb-8">
                <label class="block text-gray-700 font-medium mb-2 ml-1">Change Image (Optional)</label>
                <input type="file" name="image" accept="image/png,image/jpeg,image/gif" class="w-full px-4 py-2 border border-gray-200 rounded-lg bg-white/50 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-[#4167B1] file:text-white hover:file:bg-[#345391] transition cursor-pointer">
            </div>

            <button type="submit" class="w-full bg-[#4167B1] text-white font-semibold py-3 rounded-lg hover:bg-[#345391] shadow-lg hover:shadow-xl hover:-translate-y-0.5 active:scale-95 transition-all text-lg flex items-center justify-center gap-2">
                <i class="fa-solid fa-floppy-disk"></i> Update Post
            </button>
        </form>
    </div>

    <script>
        ClassicEditor
            .create(document.querySelector('#editor'))
            .catch(error => {
                console.error(error);
            });
    </script>
</body>
</html>