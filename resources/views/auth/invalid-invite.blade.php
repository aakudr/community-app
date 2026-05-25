<x-layouts.app :title="'Invalid invite'">
    <div class="min-h-screen bg-[#FDFDFC] px-6 py-12 text-[#1b1b18] dark:bg-[#0a0a0a] dark:text-[#EDEDEC]">
        <div class="mx-auto w-full max-w-md rounded-lg bg-white p-8 shadow-[inset_0px_0px_0px_1px_rgba(26,26,0,0.16)] dark:bg-[#161615] dark:shadow-[inset_0px_0px_0px_1px_#fffaed2d]">
            <h1 class="text-2xl font-semibold">Invite unavailable</h1>
            <p class="mt-3 text-sm text-[#706f6c] dark:text-[#A1A09A]">This invite is invalid, expired, or has already been used. Ask a community admin for a new invitation link.</p>
            <a href="{{ route('login') }}" class="mt-6 inline-block rounded-sm border border-black px-5 py-2 text-sm font-medium transition hover:bg-black hover:text-white dark:border-[#eeeeec] dark:hover:bg-[#eeeeec] dark:hover:text-[#1C1C1A]">
                Back to login
            </a>
        </div>
    </div>
</x-layouts.app>
