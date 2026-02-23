@props([
    'title',
    'description',
])

<div class="flex w-full flex-col text-center gap-1">
    <h1 class="text-2xl font-semibold tracking-tight text-base-content">
        {{ $title }}
    </h1>
    <p class="text-sm text-base-content/70">
        {{ $description }}
    </p>
</div>
