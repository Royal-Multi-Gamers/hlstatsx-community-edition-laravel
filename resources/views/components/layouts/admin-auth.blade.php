@props(['title'])
{{-- Standalone shell for admin sign-in pages: brand, one card, no navigation. --}}
@php $theme = app(\App\Services\ThemeService::class)->getActive(); @endphp
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <title>{{ $title }} — {{ config('services.hlstats.site_name') }}</title>
    <style id="hlx-theme-vars">
        :root { {!! app(\App\Services\ThemeService::class)->getCssVariables($theme) !!} }
    </style>
    @vite(['resources/css/app.css'])
</head>
<body class="hlx-auth">
    <main class="hlx-auth__main">
        <a href="{{ route('home') }}" class="hlx-brand hlx-auth__brand"><x-layout.brand :theme="$theme" /></a>
        <section class="hlx-card hlx-auth__card" aria-labelledby="hlx-auth-title">
            <div class="hlx-card__body hlx-stack">
                <h1 id="hlx-auth-title" class="hlx-auth__title">{{ $title }}</h1>
                @if($errors->any())
                    <div class="hlx-alert hlx-alert--error" role="alert">{{ $errors->first() }}</div>
                @endif
                {{ $slot }}
            </div>
        </section>
        <a href="{{ route('home') }}" class="hlx-link hlx-auth__back">{{ __('Back to the site') }}</a>
    </main>
</body>
</html>
