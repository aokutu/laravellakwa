<?php

namespace App\Support;

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use InvalidArgumentException;

class ZoneBillTable
{
    public static function tableName(string $zoneNumber): string
    {
        $suffix = preg_replace('/[^A-Za-z0-9_]/', '', trim($zoneNumber));

        if ($suffix === '') {
            throw new InvalidArgumentException("Invalid zone number [{$zoneNumber}].");
        }

        return 'bills' . $suffix;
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
            $table->float('current')->nullable();
            $table->float('previous')->nullable();
            $table->text('account')->nullable();
            $table->double('balance');
            $table->float('billed');
            $table->float('units')->nullable();
            $table->float('deduction');
            $table->double('commission');
            $table->double('charges')->nullable();
            $table->double('metercharges')->nullable();
            $table->integer('refuse')->nullable();
            $table->text('status')->nullable();
            $table->integer('reciept')->nullable();
            $table->date('date')->nullable();
            $table->text('user')->nullable();
            $table->index('date');
        });

        return $tableName;
    }
}