<?php

use App\Services\SteamService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;

uses(RefreshDatabase::class);

it('batches avatar lookups into one API call and stores misses as empty', function () {
    config(['services.steam.api_key' => 'test-key']);
    Http::fake(['api.steampowered.com/*' => Http::response(['response' => ['players' => [
        ['steamid' => '76561197960265729', 'avatarmedium' => 'https://avatars.example/a.jpg'],
    ]]])]);

    $count = app(SteamService::class)->syncAvatars(['76561197960265729', '76561197960265730']);

    expect($count)->toBe(1)
        ->and(DB::table('hlstats_SteamProfiles')->pluck('avatar', 'steamId64')->all())
        ->toEqual([76561197960265729 => 'https://avatars.example/a.jpg', 76561197960265730 => '']);
    Http::assertSentCount(1);
    Http::assertSent(fn ($r) => $r['steamids'] === '76561197960265729,76561197960265730');
});

it('serves stored avatars without calling Steam', function () {
    Http::fake();
    DB::table('hlstats_SteamProfiles')->insert([
        ['steamId64' => '76561197960265729', 'avatar' => 'https://avatars.example/a.jpg', 'updated_at' => now()],
        ['steamId64' => '76561197960265730', 'avatar' => '', 'updated_at' => now()],
    ]);

    $steam = app(SteamService::class);

    expect($steam->getAvatar('76561197960265729'))->toBe('https://avatars.example/a.jpg')
        ->and($steam->getAvatar('76561197960265730'))->toBeNull();
    Http::assertNothingSent();
});
