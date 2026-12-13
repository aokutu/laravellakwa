<?php

namespace App\Support;

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use InvalidArgumentException;

class ZoneWaterAccountTable
{
    public static function tableName(string $zoneNumber): string
    {
        $suffix = preg_replace('/[^A-Za-z0-9_]/', '', trim($zoneNumber));

        if ($suffix === '') {
            throw new InvalidArgumentException("Invalid zone number [{$zoneNumber}].");
        }

        return 'wateraccounts' . $suffix;
    }

    public static function createForZoneNumber(string $zoneNumber): string
    {
        $tableName = self::tableName($zoneNumber);

        if (Schema::hasTable($tableName)) {
            return $tableName;
        }

        Schema::create($tableName, function (Blueprint $table) {
            $table->increments('id');
            $table->text('transaction')->nullable();
            $table->double('credit')->nullable();
            $table->text('account')->nullable();
            $table->text('depositdate')->nullable();
            $table->text('code');
            $table->double('credit2')->nullable();
            $table->date('date')->nullable();
            $table->text('status');
            $table->text('linked');
            $table->text('recieptnumber');
            $table->date('recieptdate');
            $table->text('paypoint');
            $table->index('date');
        });

        return $tableName;
    }
}