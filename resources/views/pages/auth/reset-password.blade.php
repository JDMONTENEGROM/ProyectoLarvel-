@extends('layouts.auth')

@section('content')
    <div class="flex flex-col gap-6">
        <x-auth-header :title="__('Reset password')" :description="__('Please enter your new password below')" />

        <x-auth-session-status class="text-center" :status="session('status')" />

        <form method="POST" action="{{ route('password.update') }}" class="flex flex-col gap-6">
            @csrf

            <input type="hidden" name="token" value="{{ request()->route('token') }}">

            <x-input
                name="email"
                type="email"
                :label="__('Email')"
                :value="request('email')"
                required
                autocomplete="email"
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
                    data-test="reset-password-button"
                >
                    {{ __('Reset password') }}
                </x-button>
            </div>
        </form>
    </div>
@endsection
