<?php

use Livewire\Component;

new class extends Component {
    //
}; ?>

<section class="w-full">
    @include('partials.settings-heading')

    <h2 class="sr-only">{{ __('Appearance Settings') }}</h2>

    <x-pages::settings.layout :heading="__('Appearance')" :subheading="__('Update the appearance settings for your account')">
        <div class="space-y-2">
            <label class="block text-sm font-medium">{{ __('Theme') }}</label>
            <select class="select select-bordered w-full max-w-xs">
                <option value="system">{{ __('System') }}</option>
                <option value="light">{{ __('Light') }}</option>
                <option value="dark">{{ __('Dark') }}</option>
            </select>
            <p class="text-xs opacity-70">
                {{ __('Theme selection is currently visual only and does not persist.') }}
            </p>
        </div>
    </x-pages::settings.layout>
</section>
