<?php

use App\Support\ZoneBillTable;
use App\Support\ZoneNonWaterBillTable;
use App\Support\ZoneWaterAccountTable;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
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
            $suffix = (string) $number;

            foreach ([
                ZoneBillTable::tableName($suffix),
                ZoneWaterAccountTable::tableName($suffix),
                ZoneNonWaterBillTable::tableName($suffix),
            ] as $tableName) {
                if (Schema::hasTable($tableName)) {
                    Schema::table($tableName, function (Blueprint $table) {
                        $table->index('date');
                    });
                }
            }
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
            $suffix = (string) $number;

            foreach ([
                ZoneBillTable::tableName($suffix),
                ZoneWaterAccountTable::tableName($suffix),
                ZoneNonWaterBillTable::tableName($suffix),
            ] as $tableName) {
                if (Schema::hasTable($tableName)) {
                    Schema::table($tableName, function (Blueprint $table) {
                        $table->dropIndex(['date']);
                    });
                }
            }
        }
    }
};