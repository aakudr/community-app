<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $event->title }} - Calendar</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-serif">
    <div class="min-h-screen bg-white">
        <header class="border-b border-black p-4">
            <div class="max-w-4xl mx-auto flex justify-between items-center">
                <div>
                    <a href="{{ route('calendar.index') }}" class="text-sm">← Back to Calendar</a>
                    <h1 class="text-3xl font-bold mt-2">{{ $event->title }}</h1>
                </div>
                <div class="flex gap-2">
                    <a href="{{ route('calendar.events.edit', $event) }}" class="btn">Edit</a>
                    <form action="{{ route('calendar.events.destroy', $event) }}" method="POST" onsubmit="return confirm('Delete this event?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn">Delete</button>
                    </form>
                </div>
            </div>
        </header>
        
        <main class="max-w-4xl mx-auto p-4">
            <div class="card mb-4">
                <div class="text-sm mb-2">
                    {{ $event->starts_at->format('F j, Y g:i A') }}
                    @if($event->ends_at)
                        - {{ $event->ends_at->format('F j, Y g:i A') }}
                    @endif
                </div>
                @if($event->description)
                    <p class="text-lg">{{ $event->description }}</p>
                @endif
                <div class="mt-4 flex items-center gap-2">
                    <form action="{{ route('calendar.events.reactions.toggle', $event) }}" method="POST">
                        @csrf
                        <button type="submit" class="btn">
                            @if($event->reactions->contains('user_id', auth()->id()))
                                ♥ {{ $event->reactions->count() }}
                            @else
                                ♡ {{ $event->reactions->count() }}
                            @endif
                        </button>
                    </form>
                </div>
            </div>
            
            <div class="card">
                <h2 class="text-xl font-bold mb-4 border-b border-black pb-2">Comments</h2>
                
                <form action="{{ route('calendar.events.comments.store', $event) }}" method="POST" class="mb-6">
                    @csrf
                    <textarea name="content" rows="3" class="input mb-2" placeholder="Add a comment..."></textarea>
                    <button type="submit" class="btn">Post Comment</button>
                </form>
                
                <div class="space-y-4">
                    @foreach($event->comments as $comment)
                        <div class="border-b border-black pb-4 last:border-b-0">
                            <div class="flex justify-between items-start">
                                <span class="font-bold">{{ $comment->user->name }}</span>
                                <span class="text-sm">{{ $comment->created_at->diffForHumans() }}</span>
                            </div>
                            <p class="mt-2">{{ $comment->content }}</p>
                            <form action="{{ route('calendar.comments.destroy', $comment) }}" method="POST" class="mt-2">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-sm underline">Delete</button>
                            </form>
                        </div>
                    @endforeach
                </div>
            </div>
        </main>
    </div>
</body>
</html>
