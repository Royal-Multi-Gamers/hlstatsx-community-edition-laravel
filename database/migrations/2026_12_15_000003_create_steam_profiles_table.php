<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/*
 * Steam avatar URLs, filled by hlstats:steam-sync. Kept in the DB rather than
 * the cache so cache:clear / optimize:clear do not force a full resync.
 * Web-only table: the Perl daemon never reads it.
 */
return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('hlstats_SteamProfiles')) {
            return;
        }

        Schema::create('hlstats_SteamProfiles', function (Blueprint $table) {
            $table->unsignedBigInteger('steamId64')->primary();
            $table->string('avatar', 255)->default(''); // '' = private/deleted profile, already checked
            $table->timestamp('updated_at')->index();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('hlstats_SteamProfiles');
    }
};
