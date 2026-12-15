<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/*
 * MyISAM locks the whole table on every write, so the daemon inserting events
 * blocks the website reading them, and a crash can corrupt tables. InnoDB has
 * row-level locks and crash recovery. MEMORY tables (hlstats_Livestats) are
 * left as they are. Idempotent: only MyISAM tables are touched, so a run
 * interrupted part-way can simply be re-run.
 */
return new class extends Migration
{
    public function up(): void
    {
        if (! in_array(DB::getDriverName(), ['mysql', 'mariadb'], true)) {
            return;
        }

        $tables = DB::select(
            "SELECT table_name AS t FROM information_schema.tables
             WHERE table_schema = DATABASE() AND engine = 'MyISAM' AND table_type = 'BASE TABLE'"
        );

        foreach ($tables as $table) {
            // ROW_FORMAT=DYNAMIC: InnoDB rejects MyISAM's FIXED, and DYNAMIC allows long utf8mb4 index keys.
            DB::statement('ALTER TABLE `'.str_replace('`', '``', $table->t).'` ENGINE=InnoDB ROW_FORMAT=DYNAMIC');
        }
    }

    // One-way: going back to MyISAM would bring back table locks for no benefit.
    public function down(): void {}
};
