<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::table('zones')->insertOrIgnore([
            'zone' => 'dummyzone',
            'number' => '00',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    public function down(): void
    {
        DB::table('zones')
            ->where('zone', 'dummyzone')
            ->delete();
    }
};