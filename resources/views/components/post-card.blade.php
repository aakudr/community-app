@props(['post'])

<div class="border border-black bg-white p-4">
    <div class="flex items-start gap-4">
        <div class="flex-shrink-0">
            @if($post->user->avatar_path)
                <img src="{{ asset('storage/' . $post->user->avatar_path) }}" alt="{{ $post->user->name }}" class="w-10 h-10 border border-black object-cover">
            @else
                <div class="w-10 h-10 border border-black bg-gray-200 flex items-center justify-center">
                    <span class="text-sm font-serif">{{ strtoupper(substr($post->user->name, 0, 1)) }}</span>
                </div>
            @endif
        </div>
        
        <div class="flex-grow min-w-0">
            <div class="flex items-center justify-between mb-2">
                <span class="font-serif font-medium">{{ $post->user->name }}</span>
                <span class="text-sm text-gray-600">{{ $post->created_at->diffForHumans() }}</span>
            </div>
            
            <p class="font-serif text-gray-900 whitespace-pre-wrap break-words">{{ $post->content }}</p>
            
            <div class="mt-3 flex justify-end">
                <form action="{{ route('posts.destroy', $post) }}" method="POST" onsubmit="return confirm('Delete this post?');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="text-sm text-gray-600 hover:text-black underline">Delete</button>
                </form>
            </div>
        </div>
    </div>
</div>