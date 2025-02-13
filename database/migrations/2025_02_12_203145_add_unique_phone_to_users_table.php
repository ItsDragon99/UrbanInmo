<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // los seeders viejos repetian el mismo telefono
        DB::table('users')->whereIn('phone', DB::table('users')->select('phone')->whereNotNull('phone')->groupBy('phone')->havingRaw('count(*) > 1'))
            ->update(['phone' => null]);

        Schema::table('users', function (Blueprint $table) {
            $table->unique('phone');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropUnique(['phone']);
        });
    }
};
