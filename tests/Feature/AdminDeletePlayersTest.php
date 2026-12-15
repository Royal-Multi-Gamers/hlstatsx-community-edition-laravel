<?php

use App\Http\Controllers\Admin\AdminToolsController;
use App\Models\Admin;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

$tables = fn () => (new ReflectionClassConstant(AdminToolsController::class, 'PLAYER_TABLES'))->getValue();

beforeEach(function () use ($tables) {
    createLegacyOptionsTable();
    Schema::create('hlstats_Players', function (Blueprint $t) {
        $t->increments('playerId');
        $t->string('game');
        $t->integer('kills')->default(0);
        $t->integer('deaths')->default(0);
        $t->integer('connection_time')->default(0);
    });
    foreach ($tables() as $table => $columns) {
        Schema::create($table, function (Blueprint $t) use ($columns) {
            foreach ($columns as $column) {
                $t->integer($column)->nullable();
            }
        });
    }

    DB::table('hlstats_Games')->insert(['code' => 'css']);
    DB::table('hlstats_Players')->insert([
        ['playerId' => 1, 'game' => 'css', 'kills' => 0, 'deaths' => 0, 'connection_time' => 0],    // ghost
        ['playerId' => 2, 'game' => 'css', 'kills' => 0, 'deaths' => 0, 'connection_time' => 3600], // zombie-mode regular
        ['playerId' => 3, 'game' => 'css', 'kills' => 5, 'deaths' => 2, 'connection_time' => 0],
    ]);
    // Every column of every table gets a row pointing at the ghost (1) and one at the regular (2).
    foreach ($tables() as $table => $columns) {
        foreach ($columns as $column) {
            DB::table($table)->insert([[$column => 1], [$column => 2]]);
        }
    }

    $admin = new Admin(['username' => 'superadmin']);
    $admin->adminId     = 1;
    $admin->accessLevel = 'superadmin';
    $this->actingAs($admin, 'admin');
});

test('deletes only players without kills, deaths or play time, and their linked rows', function () use ($tables) {
    $this->post(route('admin.tools.delete-players'), ['game' => 'css', 'confirm' => 'DELETE'])
        ->assertSessionHasNoErrors();

    expect(DB::table('hlstats_Players')->pluck('playerId')->all())->toBe([2, 3]);
    foreach ($tables() as $table => $columns) {
        foreach ($columns as $column) {
            expect(DB::table($table)->whereNotNull($column)->pluck($column)->all())->toBe([2], "{$table}.{$column}");
        }
    }
});

test('accepts the translated confirmation word', function () {
    $this->withSession(['locale' => 'fr'])->post(route('admin.tools.delete-players'), ['game' => 'css', 'confirm' => 'SUPPRIMER'])
        ->assertSessionHasNoErrors();

    expect(DB::table('hlstats_Players')->count())->toBe(2);
});

test('rejects a wrong confirmation word', function () {
    $this->post(route('admin.tools.delete-players'), ['game' => 'css', 'confirm' => 'nope'])
        ->assertSessionHasErrors('confirm');

    expect(DB::table('hlstats_Players')->count())->toBe(3);
});
