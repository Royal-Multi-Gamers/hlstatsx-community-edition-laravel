<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/*
 * Server activity charts and the admin dashboard filter frags by server and
 * time range; without this index MySQL reads every frag of the server.
 * ALGORITHM=INPLACE, LOCK=NONE builds it online so the daemon keeps writing;
 * it needs InnoDB (previous migration). Idempotent: skipped if it exists.
 */
return new class extends Migration
{
    public function up(): void
    {
        if (! in_array(DB::getDriverName(), ['mysql', 'mariadb'], true) || $this->exists()) {
            return;
        }

        DB::statement('ALTER TABLE `hlstats_Events_Frags` ADD INDEX `serverId_eventTime` (`serverId`, `eventTime`), ALGORITHM=INPLACE, LOCK=NONE');
    }

    public function down(): void
    {
        if (in_array(DB::getDriverName(), ['mysql', 'mariadb'], true) && $this->exists()) {
            DB::statement('ALTER TABLE `hlstats_Events_Frags` DROP INDEX `serverId_eventTime`');
        }
    }

    private function exists(): bool
    {
        return DB::table('information_schema.statistics')
            ->whereRaw('table_schema = DATABASE()')
            ->where('table_name', 'hlstats_Events_Frags')
            ->where('index_name', 'serverId_eventTime')
            ->exists();
    }
};
