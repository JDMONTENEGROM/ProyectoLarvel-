<div class="flex items-start max-md:flex-col gap-8">
    <nav class="me-10 w-full pb-4 md:w-[220px]" aria-label="{{ __('Settings') }}">
        <x-menu class="menu bg-base-200 rounded-lg">
            <x-menu-item title="{{ __('Profile') }}" link="{{ route('profile.edit') }}" />
            <x-menu-item title="{{ __('Password') }}" link="{{ route('user-password.edit') }}" />
            @if (Laravel\Fortify\Features::canManageTwoFactorAuthentication())
                <x-menu-item title="{{ __('Two-Factor Auth') }}" link="{{ route('two-factor.show') }}" />
            @endif
            <x-menu-item title="{{ __('Appearance') }}" link="{{ route('appearance.edit') }}" />
        </x-menu>
    </nav>

    <div class="flex-1 self-stretch max-md:pt-6">
        <h2 class="text-xl font-semibold">{{ $heading ?? '' }}</h2>
        <p class="text-sm opacity-70">{{ $subheading ?? '' }}</p>

        <div class="mt-5 w-full max-w-lg">
            {{ $slot }}
        </div>
    </div>
</div>
