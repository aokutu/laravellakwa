<?php

namespace App\Support;

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use InvalidArgumentException;

class ZoneMeterTable
{
    public static function tableName(string $zoneNumber): string
    {
        $suffix = preg_replace('/[^A-Za-z0-9_]/', '', trim($zoneNumber));

        if ($suffix === '') {
            throw new InvalidArgumentException("Invalid zone number [{$zoneNumber}].");
        }

        return 'meters' . $suffix;
    }

    public static function createForZoneNumber(string $zoneNumber): string
    {
        $tableName = self::tableName($zoneNumber);

        if (Schema::hasTable($tableName)) {
            return $tableName;
        }

        Schema::create($tableName, function (Blueprint $table) {
            $table->increments('id');
            $table->text('meternumber')->nullable();
            $table->text('serialnumber');
            $table->text('size')->nullable();
            $table->text('account');
            $table->text('status')->nullable();
            $table->date('date')->nullable();
            
        });

        return $tableName;
    }
}