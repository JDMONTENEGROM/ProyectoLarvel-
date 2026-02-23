@props([
    'sidebar' => false,
])

@if($sidebar)
    <a {{ $attributes->merge(['class' => 'flex items-center gap-2']) }} href="{{ route('dashboard') }}" wire:navigate>
        <span class="flex aspect-square size-8 items-center justify-center rounded-md bg-accent-content text-accent-foreground">
            <x-app-logo-icon class="size-5 fill-current text-white dark:text-black" />
        </span>
        <span class="text-sm font-medium">Laravel Starter Kit</span>
    </a>
@else
    <a {{ $attributes->merge(['class' => 'flex items-center gap-2']) }} href="{{ route('dashboard') }}" wire:navigate>
        <span class="flex aspect-square size-8 items-center justify-center rounded-md bg-accent-content text-accent-foreground">
            <x-app-logo-icon class="size-5 fill-current text-white dark:text-black" />
        </span>
        <span class="text-sm font-medium">Laravel Starter Kit</span>
    </a>
@endif
