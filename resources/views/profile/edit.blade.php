@extends('layouts.app')

@section('title', 'Edit Profile')

@section('content')
@php
    $user = Auth::user();
@endphp
<div class="min-h-screen bg-white">
    <div class="max-w-2xl mx-auto px-4 py-8">
        {{-- Page Header --}}
        <div class="border-b border-black pb-4 mb-8">
            <h1 class="text-3xl font-serif">Edit Profile</h1>
        </div>

        {{-- Success Message --}}
        @if (session('success'))
            <div class="border border-black p-4 mb-6">
                <p class="font-serif">{{ session('success') }}</p>
            </div>
        @endif

        {{-- Edit Form --}}
        <form method="POST" action="{{ route('profile.update') }}" enctype="multipart/form-data" class="space-y-8">
            @csrf
            @method('PATCH')

            {{-- Bio Field --}}
            <div>
                <label for="bio" class="block font-serif text-lg mb-2">Bio</label>
                <textarea name="bio" 
                          id="bio" 
                          rows="5" 
                          maxlength="500"
                          class="w-full border border-black p-3 font-serif resize-none focus:outline-none focus:border-2">{{ old('bio', $user->bio) }}</textarea>
                <p class="text-sm text-gray-600 mt-1 font-serif">Maximum 500 characters</p>
                @error('bio')
                    <p class="text-red-600 text-sm mt-1 font-serif">{{ $message }}</p>
                @enderror
            </div>

            {{-- Avatar Field --}}
            <div>
                <label for="avatar" class="block font-serif text-lg mb-2">Avatar</label>
                
                {{-- Current Avatar Preview --}}
                @if ($user->avatar_path)
                    <div class="mb-4">
                        <p class="text-sm text-gray-600 mb-2 font-serif">Current avatar:</p>
                        <div class="w-32 h-32 border border-black">
                            <img src="{{ Storage::url($user->avatar_path) }}" 
                                 alt="Current avatar" 
                                 class="w-full h-full object-cover">
                        </div>
                    </div>
                @endif

                <input type="file" 
                       name="avatar" 
                       id="avatar" 
                       accept="image/*"
                       class="w-full border border-black p-3 font-serif">
                <p class="text-sm text-gray-600 mt-1 font-serif">Maximum file size: 2MB</p>
                @error('avatar')
                    <p class="text-red-600 text-sm mt-1 font-serif">{{ $message }}</p>
                @enderror
            </div>

            {{-- Audio Field --}}
            <div>
                <label for="audio" class="block font-serif text-lg mb-2">Introduction Audio</label>
                
                {{-- Current Audio Player --}}
                @if ($user->audio_path)
                    <div class="mb-4 border border-black p-4">
                        <p class="text-sm text-gray-600 mb-2 font-serif">Current audio:</p>
                        <audio controls class="w-full">
                            <source src="{{ Storage::url($user->audio_path) }}" type="audio/mpeg">
                            Your browser does not support the audio element.
                        </audio>
                    </div>
                @endif

                <input type="file" 
                       name="audio" 
                       id="audio" 
                       accept=".mp3,.wav,.ogg"
                       class="w-full border border-black p-3 font-serif">
                <p class="text-sm text-gray-600 mt-1 font-serif">Accepted formats: MP3, WAV, OGG. Maximum file size: 10MB</p>
                @error('audio')
                    <p class="text-red-600 text-sm mt-1 font-serif">{{ $message }}</p>
                @enderror
            </div>

            {{-- Submit Button --}}
            <div class="pt-4 border-t border-black">
                <button type="submit" class="w-full md:w-auto border border-black px-8 py-3 font-serif bg-white hover:bg-black hover:text-white transition-colors">
                    Save Profile
                </button>
            </div>
        </form>

        {{-- Back Link --}}
        <div class="mt-8">
            <a href="{{ route('profile.show', $user->id) }}" class="text-black hover:underline font-serif">
                &larr; Back to Profile
            </a>
        </div>
    </div>
</div>
@endsection
