<?php

use App\Models\Admin;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

beforeEach(function () {
    createLegacyOptionsTable();
    Schema::create('hlstats_Servers', function (Blueprint $t) {
        $t->increments('serverId');
        $t->string('name')->default('');
        $t->string('address')->default('');
        $t->integer('port')->default(0);
        $t->string('game')->default('');
        $t->string('publicaddress')->default('');
        $t->string('rcon_password')->default('');
    });
    DB::table('hlstats_Servers')->insert(['serverId' => 1, 'name' => 'S', 'address' => '1.2.3.4', 'port' => 27015, 'game' => 'css', 'rcon_password' => 'secret']);

    $admin = new Admin(['username' => 'superadmin']);
    $admin->adminId     = 1;
    $admin->accessLevel = 'superadmin';
    $this->actingAs($admin, 'admin');
});

$form = ['name' => 'S', 'address' => '1.2.3.4', 'port' => 27015, 'game' => 'css'];
$rcon = fn () => DB::table('hlstats_Servers')->where('serverId', 1)->value('rcon_password');

test('blank rcon password keeps the stored one', function () use ($form, $rcon) {
    $this->put(route('admin.servers.update', 1), $form + ['rcon_password' => ''])->assertRedirect();
    expect($rcon())->toBe('secret');
});

test('a new rcon password replaces the stored one', function () use ($form, $rcon) {
    $this->put(route('admin.servers.update', 1), $form + ['rcon_password' => 'n3w'])->assertRedirect();
    expect($rcon())->toBe('n3w');
});

test('the remove checkbox clears the rcon password', function () use ($form, $rcon) {
    $this->put(route('admin.servers.update', 1), $form + ['rcon_password' => '', 'rcon_clear' => '1'])->assertRedirect();
    expect($rcon())->toBe('');
});
