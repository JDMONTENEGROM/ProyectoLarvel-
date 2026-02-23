@extends('layouts.auth')

@section('content')
    <div class="flex flex-col gap-6">
        <x-auth-header :title="__('Create an account')" :description="__('Enter your details below to create your account')" />

        <x-auth-session-status class="text-center" :status="session('status')" />

        <form method="POST" action="{{ route('register.store') }}" class="flex flex-col gap-6">
            @csrf

            <x-input
                name="name"
                type="text"
                :label="__('Name')"
                :value="old('name')"
                required
                autofocus
                autocomplete="name"
                :placeholder="__('Full name')"
            />

            <x-input
                name="email"
                type="email"
                :label="__('Email address')"
                :value="old('email')"
                required
                autocomplete="email"
                placeholder="email@example.com"
            />

            <x-input
                name="password"
                type="password"
                :label="__('Password')"
                required
                autocomplete="new-password"
                :placeholder="__('Password')"
            />

            <x-input
                name="password_confirmation"
                type="password"
                :label="__('Confirm password')"
                required
                autocomplete="new-password"
                :placeholder="__('Confirm password')"
            />

            <div class="flex items-center justify-end">
                <x-button
                    type="submit"
                    class="w-full"
                    data-test="register-user-button"
                >
                    {{ __('Create account') }}
                </x-button>
            </div>
        </form>

        <div class="space-x-1 rtl:space-x-reverse text-center text-sm text-zinc-600 dark:text-zinc-400">
            <span>{{ __('Already have an account?') }}</span>
            <a href="{{ route('login') }}" class="link link-primary" wire:navigate>
                {{ __('Log in') }}
            </a>
        </div>
    </div>
@endsection
