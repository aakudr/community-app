@extends('layouts.app')

@section('title', $user->name . ' - Profile')

@section('content')
<div class="min-h-screen bg-white">
    <div class="max-w-2xl mx-auto px-4 py-8">
        {{-- Back Navigation --}}
        <div class="mb-8">
            <a href="{{ url('/') }}" class="text-black hover:underline font-serif">
                &larr; Back
            </a>
        </div>

        {{-- Profile Card --}}
        <div class="border border-black">
            <div class="flex flex-col md:flex-row">
                {{-- Avatar Section --}}
                <div class="w-full md:w-48 border-b md:border-b-0 md:border-r border-black flex-shrink-0">
                    @if ($user->avatar_path)
                        <img src="{{ Storage::url($user->avatar_path) }}" 
                             alt="{{ $user->name }}" 
                             class="w-full aspect-square object-cover">
                    @else
                        <div class="w-full aspect-square bg-gray-100 flex items-center justify-center">
                            <svg class="w-16 h-16 text-gray-400" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd"/>
                            </svg>
                        </div>
                    @endif
                </div>

                {{-- User Info Section --}}
                <div class="flex-1 p-6">
                    {{-- Name --}}
                    <h1 class="text-3xl font-serif mb-4">{{ $user->name }}</h1>

                    {{-- Bio --}}
                    @if ($user->bio)
                        <div class="mb-6">
                            <p class="font-serif text-base leading-relaxed">{{ $user->bio }}</p>
                        </div>
                    @endif

                    {{-- Join Date --}}
                    <div class="text-sm text-gray-600 font-serif">
                        Member since {{ $user->created_at->format('F Y') }}
                    </div>
                </div>
            </div>

            {{-- Audio Section --}}
            @if ($user->audio_path)
                <div class="border-t border-black p-6">
                    <h2 class="text-lg font-serif mb-4">Introduction</h2>
                    <div class="border border-black p-4">
                        <audio controls class="w-full">
                            <source src="{{ Storage::url($user->audio_path) }}" type="audio/mpeg">
                            Your browser does not support the audio element.
                        </audio>
                    </div>
                </div>
            @endif
        </div>

        {{-- Edit Link (if viewing own profile) --}}
        @auth
            @if (Auth::id() === $user->id)
                <div class="mt-6 text-center">
                    <a href="{{ route('profile.edit') }}" class="inline-block border border-black px-6 py-2 font-serif hover:bg-black hover:text-white transition-colors">
                        Edit Profile
                    </a>
                </div>
            @endif
        @endauth
    </div>
</div>
@endsection
