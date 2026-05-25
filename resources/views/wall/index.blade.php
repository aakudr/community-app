<x-app-layout>
    <x-slot name="title">Wall - Community App</x-slot>

    <div class="min-h-screen bg-white">
        <div class="max-w-2xl mx-auto p-4">
            <header class="border border-black p-4 mb-6">
                <h1 class="text-2xl font-serif">Community Wall</h1>
            </header>

            @auth
            <section class="border border-black p-4 mb-6">
                <form action="{{ route('posts.store') }}" method="POST" id="post-form">
                    @csrf
                    <div class="mb-4">
                        <textarea
                            name="content"
                            rows="3"
                            class="input w-full resize-none"
                            placeholder="What's on your mind?"
                            maxlength="2000"
                            required
                        >{{ old('content') }}</textarea>
                        @error('content')
                            <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    <div class="flex justify-between items-center">
                        <span class="text-sm text-gray-600">Max 2000 characters</span>
                        <button type="submit" class="btn">Post</button>
                    </div>
                </form>
            </section>
            @endauth

            @guest
            <section class="border border-black p-4 mb-6 text-center">
                <p class="mb-2">Please <a href="{{ route('login') }}" class="underline">login</a> to post.</p>
            </section>
            @endguest

            <section class="space-y-4">
                @forelse($posts as $post)
                    <x-post-card :post="$post" />
                @empty
                    <div class="border border-black p-8 text-center">
                        <p class="text-gray-600">No posts yet. Be the first to share!</p>
                    </div>
                @endforelse
            </section>

            <div class="mt-6">
                {{ $posts->links() }}
            </div>
        </div>
    </div>

    @auth
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const form = document.getElementById('post-form');
            const textarea = form.querySelector('textarea');
            
            form.addEventListener('submit', function(e) {
                if (textarea.value.trim() === '') {
                    e.preventDefault();
                    textarea.focus();
                }
            });
        });
    </script>
    @endauth
</x-app-layout>