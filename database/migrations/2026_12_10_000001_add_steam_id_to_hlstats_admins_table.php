<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('hlstats_Admins') || Schema::hasColumn('hlstats_Admins', 'steam_id')) {
            return;
        }

        Schema::table('hlstats_Admins', function (Blueprint $table) {
            $table->string('steam_id', 32)->nullable()->unique()->after('username');
        });
    }

    public function down(): void
    {
        if (!Schema::hasTable('hlstats_Admins') || !Schema::hasColumn('hlstats_Admins', 'steam_id')) {
            return;
        }

        Schema::table('hlstats_Admins', function (Blueprint $table) {
            $table->dropUnique(['steam_id']);
            $table->dropColumn('steam_id');
        });
    }
};
