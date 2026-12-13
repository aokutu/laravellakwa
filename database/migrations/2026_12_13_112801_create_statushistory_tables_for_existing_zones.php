<?php

use App\Support\ZoneStatusHistoryTable;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('zones')) {
            return;
        }

        $zoneNumbers = DB::table('zones')
            ->whereNotNull('number')
            ->pluck('number');

        foreach ($zoneNumbers as $number) {
            ZoneStatusHistoryTable::createForZoneNumber((string) $number);
        }
    }

    public function down(): void
    {
        if (! Schema::hasTable('zones')) {
            return;
        }

        $zoneNumbers = DB::table('zones')
            ->whereNotNull('number')
            ->pluck('number');

        foreach ($zoneNumbers as $number) {
            $suffix = preg_replace('/[^A-Za-z0-9_]/', '', (string) $number);

            if ($suffix !== '') {
                Schema::dropIfExists('statushistory' . $suffix);
            }
        }
    }
};