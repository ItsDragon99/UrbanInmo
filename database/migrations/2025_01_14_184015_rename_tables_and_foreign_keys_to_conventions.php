<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    private const COLUMNS = [
        'real_estates' => ['id_address' => 'address_id'],
        'photos' => ['id_real_estate' => 'real_estate_id'],
        'rentals' => ['id_real_estate' => 'real_estate_id'],
        'comments' => ['id_rentals' => 'rental_id'],
    ];

    // la vista realestate_view sigue funcionando, postgres guarda referencias por id
    public function up(): void
    {
        Schema::rename('address', 'addresses');
        Schema::rename('real_estate', 'real_estates');

        foreach (self::COLUMNS as $table => $columns) {
            Schema::table($table, function (Blueprint $table) use ($columns) {
                foreach ($columns as $from => $to) {
                    $table->renameColumn($from, $to);
                }
            });
        }
    }

    public function down(): void
    {
        foreach (self::COLUMNS as $table => $columns) {
            Schema::table($table, function (Blueprint $table) use ($columns) {
                foreach ($columns as $from => $to) {
                    $table->renameColumn($to, $from);
                }
            });
        }

        Schema::rename('real_estates', 'real_estate');
        Schema::rename('addresses', 'address');
    }
};
