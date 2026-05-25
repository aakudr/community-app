<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Edit Event - Calendar</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-serif">
    <div class="min-h-screen bg-white">
        <header class="border-b border-black p-4">
            <div class="max-w-2xl mx-auto">
                <a href="{{ route('calendar.index') }}" class="text-sm">← Back to Calendar</a>
                <h1 class="text-3xl font-bold mt-2">Edit Event</h1>
            </div>
        </header>
        
        <main class="max-w-2xl mx-auto p-4">
            <form action="{{ route('calendar.events.update', $event) }}" method="POST" class="card">
                @csrf
                @method('PATCH')
                
                <div class="mb-4">
                    <label class="block font-bold mb-2">Title</label>
                    <input type="text" name="title" class="input" value="{{ old('title', $event->title) }}" required>
                </div>
                
                <div class="mb-4">
                    <label class="block font-bold mb-2">Description</label>
                    <textarea name="description" rows="4" class="input">{{ old('description', $event->description) }}</textarea>
                </div>
                
                <div class="mb-4">
                    <label class="block font-bold mb-2">Starts At</label>
                    <input type="datetime-local" name="starts_at" class="input" value="{{ old('starts_at', $event->starts_at->format('Y-m-d\TH:i')) }}" required>
                </div>
                
                <div class="mb-4">
                    <label class="block font-bold mb-2">Ends At (Optional)</label>
                    <input type="datetime-local" name="ends_at" class="input" value="{{ old('ends_at', $event->ends_at ? $event->ends_at->format('Y-m-d\TH:i') : '') }}">
                </div>
                
                <button type="submit" class="btn">Update Event</button>
            </form>
        </main>
    </div>
</body>
</html>
