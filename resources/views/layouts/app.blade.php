<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="dark">
    <head>
        @include('partials.head')
    </head>
    <body class="min-h-screen bg-base-100 font-sans antialiased">
        <x-main full-width>
            <x-slot:sidebar drawer="main-drawer" collapsible class="bg-base-200">
                <div class="p-6 pt-3">
                    <x-app-logo href="{{ route('dashboard') }}" wire:navigate />
                </div>

                <x-menu activate-by-route>
                    <x-menu-item title="Dashboard" icon="o-home" link="{{ route('dashboard') }}" />
                    <x-menu-item title="Incapacidades" icon="o-clipboard" link="{{ route('incapacity-requests.index') }}" />

                    <x-menu-separator />

                    <x-menu-item title="Repository" icon="o-code-bracket" href="https://github.com/laravel/livewire-starter-kit" target="_blank" />
                    <x-menu-item title="Documentation" icon="o-book-open" href="https://laravel.com/docs/starter-kits#livewire" target="_blank" />

                    <x-menu-separator />

                    <form method="POST" action="{{ route('logout') }}" class="px-2 pb-4 pt-2">
                        @csrf
                        <button
                            type="submit"
                            class="flex w-full items-center gap-2 rounded-lg px-3 py-2 text-sm hover:bg-base-300"
                        >
                            <x-icon name="o-arrow-right-start-on-rectangle" />
                            <span>{{ __('Log Out') }}</span>
                        </button>
                    </form>
                </x-menu>
            </x-slot:sidebar>

            <x-slot:content>
                <div class="lg:hidden flex items-center justify-between p-4 border-b">
                    <label for="main-drawer" class="btn btn-ghost drawer-button lg:hidden">
                        <x-icon name="o-bars-3" />
                    </label>
                    <x-app-logo href="{{ route('dashboard') }}" wire:navigate />
                    <div>
                        <x-theme-toggle />
                    </div>
                </div>

                <div class="p-4 md:p-8">
                    {{ $slot ?? '' }}
                    @yield('content')
                </div>
            </x-slot:content>
        </x-main>

        <x-toast />
    </body>
</html>
