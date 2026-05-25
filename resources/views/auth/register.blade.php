<x-layouts.app :title="'Complete registration'">
    <div class="min-h-screen bg-[#FDFDFC] px-6 py-12 text-[#1b1b18] dark:bg-[#0a0a0a] dark:text-[#EDEDEC]">
        <div class="mx-auto w-full max-w-md rounded-lg bg-white p-8 shadow-[inset_0px_0px_0px_1px_rgba(26,26,0,0.16)] dark:bg-[#161615] dark:shadow-[inset_0px_0px_0px_1px_#fffaed2d]">
            <h1 class="text-2xl font-semibold">Create your account</h1>
            <p class="mt-2 text-sm text-[#706f6c] dark:text-[#A1A09A]">This invite is reserved for {{ $invite->email }} and expires on {{ $invite->expires_at->toDayDateTimeString() }}.</p>

            <form method="POST" action="{{ route('register.store') }}" class="mt-6 space-y-5">
                @csrf
                <input type="hidden" name="token" value="{{ $invite->token }}">

                <div>
                    <label for="name" class="mb-2 block text-sm font-medium">Name</label>
                    <input id="name" name="name" type="text" value="{{ old('name') }}" required autofocus class="w-full rounded-sm border border-[#d6d3d1] bg-transparent px-3 py-2 text-sm outline-none transition focus:border-[#f53003] dark:border-[#3E3E3A]">
                    @error('name')
                        <p class="mt-2 text-sm text-[#f53003]">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="email" class="mb-2 block text-sm font-medium">Email</label>
                    <input id="email" name="email" type="email" value="{{ old('email', $invite->email) }}" readonly required class="w-full rounded-sm border border-[#d6d3d1] bg-[#f5f5f4] px-3 py-2 text-sm outline-none dark:border-[#3E3E3A] dark:bg-[#1f1f1d]">
                    @error('email')
                        <p class="mt-2 text-sm text-[#f53003]">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="password" class="mb-2 block text-sm font-medium">Password</label>
                    <input id="password" name="password" type="password" required class="w-full rounded-sm border border-[#d6d3d1] bg-transparent px-3 py-2 text-sm outline-none transition focus:border-[#f53003] dark:border-[#3E3E3A]">
                    @error('password')
                        <p class="mt-2 text-sm text-[#f53003]">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="password_confirmation" class="mb-2 block text-sm font-medium">Confirm password</label>
                    <input id="password_confirmation" name="password_confirmation" type="password" required class="w-full rounded-sm border border-[#d6d3d1] bg-transparent px-3 py-2 text-sm outline-none transition focus:border-[#f53003] dark:border-[#3E3E3A]">
                </div>

                <button type="submit" class="inline-block w-full rounded-sm border border-black bg-[#1b1b18] px-5 py-2 text-sm font-medium text-white transition hover:bg-black dark:border-[#eeeeec] dark:bg-[#eeeeec] dark:text-[#1C1C1A] dark:hover:bg-white">
                    Create account
                </button>
            </form>
        </div>
    </div>
</x-layouts.app>
