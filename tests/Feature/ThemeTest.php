<?php

use App\Services\ThemeService;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;

test('theme service returns active theme', function () {
    $service = app(ThemeService::class);
    $theme   = $service->getActive();

    expect($theme)->toBeArray()
        ->and($theme)->toHaveKey('meta')
        ->and($theme)->toHaveKey('colors');
});

test('theme service returns all themes', function () {
    $service = app(ThemeService::class);
    $themes  = $service->getAll();

    expect($themes)->toBeInstanceOf(Collection::class)
        ->and(count($themes))->toBeGreaterThanOrEqual(7)
        ->and($themes->pluck('meta.slug'))->toContain('rmg-neon');
});

test('css variables are generated from theme', function () {
    $service = app(ThemeService::class);
    $theme   = $service->getActive();
    $css     = $service->getCssVariables($theme);

    expect($css)->toBeString()
        ->and($css)->toContain('--');
});

test('setting active theme updates cache', function () {
    $service = app(ThemeService::class);
    Cache::forget('theme.active');

    $service->setActive('hlstatsx-dark');
    $theme = $service->getActive();

    expect($theme['meta']['slug'] ?? '')->toBe('hlstatsx-dark');
});

test('css variables include the components section and skip unsafe values', function () {
    $css = app(ThemeService::class)->getCssVariables([
        'colors'     => ['bg-body' => '#000', 'evil' => 'red;} body{display:none'],
        'components' => ['card-shadow' => 'none'],
    ]);

    expect($css)->toContain('--bg-body: #000;')
        ->and($css)->toContain('--card-shadow: none;')
        ->and($css)->not->toContain('evil');
});

test('every built-in theme declares the schema 2 sections', function () {
    foreach (glob(resource_path('themes/*/theme.json')) as $file) {
        $theme = json_decode(file_get_contents($file), true);
        expect($theme)->toHaveKeys(['meta.slug', 'meta.name', 'colors', 'typography', 'layout', 'components'])
            ->and($theme['meta']['schema'] ?? null)->toBe(2);
    }
});

test('visitors cannot pick their own theme', function () {
    $this->get('/theme/carbon')->assertNotFound();
});
