<?php

use App\Models\Admin;
use App\Models\User;
use App\Notifications\ConfirmAccountDeletion;
use Illuminate\Auth\Notifications\VerifyEmail;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\URL;

const STEAM_ID = '76561197960287930'; // account id 22202 -> STEAM_0:0:11101

beforeEach(function () {
    // The HLstatsX tables come from install.sql, not migrations: create the few the flows touch.
    Schema::create('hlstats_Players', function (Blueprint $t) {
        $t->increments('playerId');
        $t->string('lastName')->default('');
        $t->string('fullName')->nullable();
        $t->string('email')->nullable();
        $t->string('homepage')->nullable();
        $t->integer('activity')->default(0);
        $t->integer('kills')->default(0);
    });
    Schema::create('hlstats_PlayerUniqueIds', function (Blueprint $t) {
        $t->integer('playerId');
        $t->string('uniqueId');
    });
    Schema::create('hlstats_Events_Frags', function (Blueprint $t) {
        $t->integer('killerId');
        $t->integer('victimId');
    });
});

function fakeSteamCallback(): \Illuminate\Testing\TestResponse
{
    Http::fake(['steamcommunity.com/*' => Http::response("ns:http://specs.openid.net/auth/2.0\nis_valid:true\n")]);

    return test()->get(route('steam.callback', [
        'openid_mode' => 'id_res',
        'openid_claimed_id' => 'https://steamcommunity.com/openid/id/' . STEAM_ID,
    ]));
}

test('steam login signs a linked admin into the admin guard', function () {
    Admin::create(['username' => 'boss', 'steam_id' => STEAM_ID, 'password' => Hash::make('x'), 'accessLevel' => 'superadmin']);

    fakeSteamCallback()->assertRedirect(route('account.index'));
    $this->get(route('account.index'))->assertSee(route('admin.dashboard'));

    expect(auth('admin')->user()?->username)->toBe('boss');
});

test('a user already signed in before their steam id was made admin gets admin access', function () {
    $user = User::factory()->create(['steam_id' => STEAM_ID]);
    Admin::create(['username' => 'boss', 'steam_id' => STEAM_ID, 'password' => Hash::make('x'), 'accessLevel' => 'superadmin']);

    $this->actingAs($user, 'web')->get(route('account.index'))->assertSee(route('admin.dashboard'));
    expect(auth('admin')->user()?->username)->toBe('boss');
});

test('steam login without admin entry does not grant admin access', function () {
    fakeSteamCallback();
    $this->get(route('account.index'))->assertDontSee(route('admin.dashboard'));

    expect(auth()->check())->toBeTrue()
        ->and(auth('admin')->check())->toBeFalse();
});

test('switching to a non-admin steam account drops the previous admin session', function () {
    $admin = Admin::create(['username' => 'boss', 'steam_id' => '76561197960265729', 'password' => Hash::make('x'), 'accessLevel' => 'superadmin']);
    $this->actingAs($admin, 'admin');

    $this->actingAs(User::factory()->create(['steam_id' => STEAM_ID]), 'web')->get(route('admin.dashboard'))
        ->assertRedirect(route('admin.login'));
});

test('a password-authenticated admin links their steam account on steam login', function () {
    $admin = Admin::create(['username' => 'boss', 'password' => Hash::make('x'), 'accessLevel' => 'superadmin']);
    $this->actingAs($admin, 'admin');

    fakeSteamCallback();

    expect($admin->fresh()->steam_id)->toBe(STEAM_ID);
});

test('first steam login asks for an e-mail and locks the account until confirmed', function () {
    fakeSteamCallback();
    $user = User::where('steam_id', STEAM_ID)->first();

    expect($user->hasVerifiedEmail())->toBeFalse();
    $this->get(route('account.index'))->assertSee(__('Account e-mail'))->assertDontSee(__('Delete my account'));
    $this->post(route('account.delete.request'))->assertRedirect(route('account.index'));
});

test('adding an e-mail sends a verification link that confirms it', function () {
    Notification::fake();
    $user = User::factory()->unverified()->create(['steam_id' => STEAM_ID, 'email' => STEAM_ID . '@steam.local']);

    $this->actingAs($user)->post(route('account.email'), ['account_email' => 'player@example.com'])
        ->assertSessionHasNoErrors();

    $user->refresh();
    expect($user->email)->toBe('player@example.com');
    Notification::assertSentTo($user, VerifyEmail::class);

    $url = URL::temporarySignedRoute('verification.verify', now()->addHour(), ['id' => $user->id, 'hash' => sha1($user->email)]);
    $this->get($url)->assertRedirect(route('account.index'));
    expect($user->fresh()->hasVerifiedEmail())->toBeTrue();
});

test('account deletion is confirmed by e-mail and purges stats on every server', function () {
    Notification::fake();
    $user = User::factory()->create(['steam_id' => STEAM_ID]);
    $mine = DB::table('hlstats_Players')->insertGetId(['lastName' => 'me']);
    $mineOtherGame = DB::table('hlstats_Players')->insertGetId(['lastName' => 'me too']);
    $other = DB::table('hlstats_Players')->insertGetId(['lastName' => 'other']);
    DB::table('hlstats_PlayerUniqueIds')->insert([
        ['playerId' => $mine, 'uniqueId' => '0:11101'],
        ['playerId' => $mineOtherGame, 'uniqueId' => 'STEAM_0:0:11101'],
        ['playerId' => $other, 'uniqueId' => '0:999'],
    ]);
    DB::table('hlstats_Events_Frags')->insert([
        ['killerId' => $other, 'victimId' => $mine],
        ['killerId' => $other, 'victimId' => $other],
    ]);

    $this->actingAs($user)->post(route('account.delete.request'))->assertRedirect(route('account.index'));
    expect(User::find($user->id))->not->toBeNull(); // nothing deleted before the e-mail link is used

    $url = null;
    Notification::assertSentTo($user, ConfirmAccountDeletion::class, function ($n) use ($user, &$url) {
        $url = $n->toMail($user)->actionUrl;
        return true;
    });

    $this->get($url)->assertOk()->assertSee(__('Delete permanently'));
    $this->post($url)->assertRedirect(route('home'));

    expect(User::find($user->id))->toBeNull()
        ->and(DB::table('hlstats_Players')->pluck('playerId')->all())->toBe([$other])
        ->and(DB::table('hlstats_PlayerUniqueIds')->count())->toBe(1)
        ->and(DB::table('hlstats_Events_Frags')->count())->toBe(1);
});

test('account deletion link without a valid signature is rejected', function () {
    $user = User::factory()->create(['steam_id' => STEAM_ID]);

    $this->post(route('account.delete.destroy', $user))->assertForbidden();
    expect(User::find($user->id))->not->toBeNull();
});

test('admin users created with a steam id can sign in with steam, and "no access" revokes it', function () {
    Schema::create('hlstats_Users', function (Blueprint $t) {
        $t->string('username')->primary();
        $t->string('password');
        $t->integer('acclevel');
        $t->integer('playerId');
    });
    $this->actingAs(Admin::create(['username' => 'root', 'password' => Hash::make('x'), 'accessLevel' => 'superadmin']), 'admin');

    $this->post(route('admin.admin-users.store'), ['username' => 'mod', 'steam_id' => STEAM_ID, 'acclevel' => 80])
        ->assertSessionHasNoErrors();
    expect(Admin::where('steam_id', STEAM_ID)->value('accessLevel'))->toBe('admin');

    $this->put(route('admin.admin-users.update', 'mod'), ['steam_id' => STEAM_ID, 'acclevel' => 0])
        ->assertSessionHasNoErrors();
    expect(Admin::where('username', 'mod')->exists())->toBeFalse();
});

test('help page explains account creation and data deletion', function () {
    $this->get(route('help'))->assertOk()
        ->assertSee(__('Create your account'))
        ->assertSee(__('Delete your account and data'))
        ->assertSee(route('steam.login'), false)
        ->assertSee(route('account.index'), false);
});
