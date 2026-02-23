<?php

use App\Concerns\PasswordValidationRules;
use App\Livewire\Actions\Logout;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

new class extends Component {
    use PasswordValidationRules;

    public string $password = '';

    /**
     * Delete the currently authenticated user.
     */
    public function deleteUser(Logout $logout): void
    {
        $this->validate([
            'password' => $this->currentPasswordRules(),
        ]);

        tap(Auth::user(), $logout(...))->delete();

        $this->redirect('/', navigate: true);
    }
}; ?>

<section class="mt-10 space-y-6">
    <div class="relative mb-5">
        <h3 class="text-lg font-semibold">{{ __('Delete account') }}</h3>
        <p class="text-sm opacity-70">{{ __('Delete your account and all of its resources') }}</p>
    </div>

    <form method="POST" wire:submit="deleteUser" class="space-y-4">
        <p class="text-sm opacity-70">
            {{ __('Once your account is deleted, all of its resources and data will be permanently deleted. Please enter your password to confirm you would like to permanently delete your account.') }}
        </p>

        <x-input wire:model="password" :label="__('Password')" type="password" />

        <div class="flex justify-end gap-2">
            <x-button type="button" class="btn-ghost" onclick="history.back()">
                {{ __('Cancel') }}
            </x-button>
            <x-button class="btn-error" type="submit" data-test="confirm-delete-user-button">
                {{ __('Delete account') }}
            </x-button>
        </div>
    </form>
</section>
