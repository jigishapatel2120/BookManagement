<aside class="hidden sm:block w-64 bg-white border-r border-gray-200 min-h-screen">
    <div class="p-4">
        <div class="mb-6">
            <a href="{{ route('dashboard') }}" class="flex items-center space-x-2">
                <x-application-logo class="h-8 w-auto" />
                <span class="text-lg font-semibold">{{ config('app.name', 'Laravel') }}</span>
            </a>
        </div>

        <nav class="space-y-1">
            <x-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')">
                {{ __('Dashboard') }}
            </x-nav-link>

            <x-nav-link :href="route('books.index')" :active="request()->routeIs('books.*')">
                {{ __('Books') }}
            </x-nav-link>

            <x-nav-link :href="route('profile.edit')" :active="request()->routeIs('profile.*')">
                {{ __('Profile') }}
            </x-nav-link>
        </nav>
    </div>
</aside>
