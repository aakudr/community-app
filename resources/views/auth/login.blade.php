<x-layouts.app :title="'Login'">
    <div class="min-h-screen bg-[#FDFDFC] px-6 py-12 text-[#1b1b18] dark:bg-[#0a0a0a] dark:text-[#EDEDEC]">
        <div class="mx-auto w-full max-w-md rounded-lg bg-white p-8 shadow-[inset_0px_0px_0px_1px_rgba(26,26,0,0.16)] dark:bg-[#161615] dark:shadow-[inset_0px_0px_0px_1px_#fffaed2d]">
            <h1 class="text-2xl font-semibold">Sign in</h1>
            <p class="mt-2 text-sm text-[#706f6c] dark:text-[#A1A09A]">Use your invited account credentials to access the community.</p>

            @if (session('status'))
                <div class="mt-6 rounded-sm border border-emerald-600/20 bg-emerald-50 px-4 py-3 text-sm text-emerald-800 dark:border-emerald-500/20 dark:bg-emerald-950/40 dark:text-emerald-200">
                    {{ session('status') }}
                </div>
            @endif

            <form method="POST" action="{{ route('login.store') }}" class="mt-6 space-y-5">
                @csrf

                <div>
                    <label for="email" class="mb-2 block text-sm font-medium">Email</label>
                    <input id="email" name="email" type="email" value="{{ old('email') }}" required autofocus class="w-full rounded-sm border border-[#d6d3d1] bg-transparent px-3 py-2 text-sm outline-none transition focus:border-[#f53003] dark:border-[#3E3E3A]">
                    @error('email')
                        <p class="mt-2 text-sm text-[#f53003]">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="password" class="mb-2 block text-sm font-medium">Password</label>
                    <input id="password" name="password" type="password" required class="w-full rounded-sm border border-[#d6d3d1] bg-transparent px-3 py-2 text-sm outline-none transition focus:border-[#f53003] dark:border-[#3E3E3A]">
                </div>

                <label class="flex items-center gap-2 text-sm">
                    <input type="checkbox" name="remember" value="1" class="rounded border-[#d6d3d1] text-[#f53003] focus:ring-[#f53003] dark:border-[#3E3E3A]">
                    <span>Remember me</span>
                </label>

                <button type="submit" class="inline-block w-full rounded-sm border border-black bg-[#1b1b18] px-5 py-2 text-sm font-medium text-white transition hover:bg-black dark:border-[#eeeeec] dark:bg-[#eeeeec] dark:text-[#1C1C1A] dark:hover:bg-white">
                    Login
                </button>
            </form>
        </div>
    </div>
</x-layouts.app>
