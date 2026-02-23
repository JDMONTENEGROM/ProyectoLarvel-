@extends('layouts.auth')

@section('content')
    <div class="flex flex-col gap-6">
        <x-auth-header :title="__('Log in to your account')" :description="__('Enter your email and password below to log in')" />

        <x-auth-session-status class="text-center" :status="session('status')" />

        <form method="POST" action="{{ route('login.store') }}" class="flex flex-col gap-6">
            @csrf

            <x-input
                name="email"
                type="email"
                :label="__('Email address')"
                :value="old('email')"
                required
                autofocus
                autocomplete="email"
                placeholder="email@example.com"
            />

            <div class="relative">
                <x-input
                    name="password"
                    type="password"
                    :label="__('Password')"
                    required
                    autocomplete="current-password"
                    :placeholder="__('Password')"
                />

                @if (Route::has('password.request'))
                    <a
                        href="{{ route('password.request') }}"
                        class="absolute top-0 end-0 text-sm link link-primary"
                        wire:navigate
                    >
                        {{ __('Forgot your password?') }}
                    </a>
                @endif
            </div>

            <label class="flex items-center gap-2 text-sm cursor-pointer">
                <input
                    type="checkbox"
                    name="remember"
                    value="1"
                    @checked(old('remember'))
                    class="checkbox checkbox-sm"
                >
                <span>{{ __('Remember me') }}</span>
            </label>

            <div class="flex items-center justify-end">
                <x-button
                    type="submit"
                    class="w-full"
                    data-test="login-button"
                >
                    {{ __('Log in') }}
                </x-button>
            </div>
        </form>

        @if (Route::has('register'))
            <div class="space-x-1 text-sm text-center rtl:space-x-reverse text-zinc-600 dark:text-zinc-400">
                <span>{{ __('Don\'t have an account?') }}</span>
                <a href="{{ route('register') }}" class="link link-primary" wire:navigate>
                    {{ __('Sign up') }}
                </a>
            </div>
        @endif
    </div>
@endsection
