<?php

namespace App\Support;

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use InvalidArgumentException;

class ZoneAccountTable
{
    public static function tableName(string $zoneNumber): string
    {
        $suffix = preg_replace('/[^A-Za-z0-9_]/', '', trim($zoneNumber));

        if ($suffix === '') {
            throw new InvalidArgumentException("Invalid zone number [{$zoneNumber}].");
        }

        return 'accounts' . $suffix;
    }

    public static function createForZoneNumber(string $zoneNumber): string
    {
        $tableName = self::tableName($zoneNumber);

        if (Schema::hasTable($tableName)) {
            return $tableName;
        }

        Schema::create($tableName, function (Blueprint $table) {
            $table->increments('id');
            $table->text('client')->nullable();
            $table->text('class')->nullable();
            $table->text('account')->nullable();
            $table->text('meternumber')->nullable();
            $table->text('size')->nullable();
            $table->text('location')->nullable();
            $table->text('contact')->nullable();
            $table->text('status')->nullable();
            $table->text('idnumber');
            $table->text('user')->nullable();
            $table->date('date')->nullable();
            $table->date('date2');
            $table->text('id2')->nullable();
            $table->float('email')->nullable();
            $table->bigInteger('balance')->nullable();
            $table->text('avg');
            $table->integer('avgunit');
            $table->text('longitude');
            $table->text('lattitude');
            $table->text('clientemail');
            $table->text('plotnumber');
            $table->double('deposit');
        });

        return $tableName;
    }
}