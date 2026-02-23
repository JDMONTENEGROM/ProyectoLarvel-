@extends('layouts.auth')

@section('content')
    <div class="rounded-xl border bg-white dark:bg-stone-950 dark:border-stone-800 text-stone-800 shadow-xs px-10 py-8">
        {{ $slot }}
    </div>
@endsection
