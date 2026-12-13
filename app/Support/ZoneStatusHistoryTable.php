<?php

namespace App\Support;

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use InvalidArgumentException;

class ZoneStatusHistoryTable
{
    public static function tableName(string $zoneNumber): string
    {
        $suffix = preg_replace('/[^A-Za-z0-9_]/', '', trim($zoneNumber));

        if ($suffix === '') {
            throw new InvalidArgumentException("Invalid zone number [{$zoneNumber}].");
        }

        return 'statushistory' . $suffix;
    }

    public static function createForZoneNumber(string $zoneNumber): string
    {
        $tableName = self::tableName($zoneNumber);

        if (Schema::hasTable($tableName)) {
            return $tableName;
        }

        Schema::create($tableName, function (Blueprint $table) {
            $table->increments('id');
            $table->text('account');
            $table->text('meter');
            $table->text('status');
            $table->text('task');
            $table->date('date');
            $table->index('date');
        });

        return $tableName;
    }
}