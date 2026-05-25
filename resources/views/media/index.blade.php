<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Media - {{ config('app.name') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-serif">
    <div class="min-h-screen bg-white">
        <header class="border-b border-black p-4">
            <div class="max-w-6xl mx-auto">
                <h1 class="text-2xl font-bold">Cloud Storage</h1>
            </div>
        </header>
        
        <main class="max-w-6xl mx-auto p-4">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                <aside class="card">
                    <h2 class="font-bold mb-4 border-b border-black pb-2">Folders</h2>
                    <ul class="space-y-2">
                        <li><a href="{{ route('media.index', 'root') }}" class="{{ $folder === 'root' ? 'font-bold' : '' }}">Root</a></li>
                        @foreach($folders as $f)
                            @if($f !== 'root')
                                <li><a href="{{ route('media.index', $f) }}" class="{{ $folder === $f ? 'font-bold' : '' }}">{{ $f }}</a></li>
                            @endif
                        @endforeach
                    </ul>
                    
                    <form action="{{ route('media.folder.create') }}" method="POST" class="mt-4 pt-4 border-t border-black">
                        @csrf
                        <input type="text" name="name" placeholder="New folder name" class="input mb-2">
                        <button type="submit" class="btn w-full">Create Folder</button>
                    </form>
                </aside>
                
                <div class="md:col-span-3">
                    <div class="card mb-4">
                        <h2 class="font-bold mb-4">Upload to {{ $folder }}</h2>
                        <form action="{{ route('media.store') }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            <input type="hidden" name="folder" value="{{ $folder }}">
                            <input type="file" name="file" accept="image/*,video/*" class="input mb-2" required>
                            <button type="submit" class="btn">Upload</button>
                        </form>
                    </div>
                    
                    <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                        @foreach($files as $file)
                            <div class="card">
                                @if(str_starts_with($file->mime_type, 'image/'))
                                    <img src="{{ Storage::url($file->path) }}" alt="{{ $file->original_name }}" class="w-full h-32 object-cover mb-2">
                                @else
                                    <div class="w-full h-32 bg-gray-100 flex items-center justify-center mb-2">Video</div>
                                @endif
                                <p class="text-sm truncate">{{ $file->original_name }}</p>
                                <p class="text-xs">{{ number_format($file->size / 1024 / 1024, 2) }} MB</p>
                                <div class="flex gap-2 mt-2">
                                    <a href="{{ route('media.download', $file) }}" class="text-sm underline">Download</a>
                                    <form action="{{ route('media.destroy', $file) }}" method="POST" class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-sm underline">Delete</button>
                                    </form>
                                </div>
                            </div>
                        @endforeach
                    </div>
                    
                    {{ $files->links() }}
                </div>
            </div>
        </main>
    </div>
</body>
</html>
