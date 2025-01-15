<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    private const CHECKS = [
        'comments' => ['comments_rating_check' => 'rating BETWEEN 1 AND 5'],
        'rentals' => ['rentals_dates_check' => 'rent_end IS NULL OR rent_end >= rent_start'],
        'real_estates' => [
            'real_estates_price_check' => 'price >= 0',
            'real_estates_size_check' => 'size > 0',
        ],
        'users' => ['users_role_check' => "role IN ('admin', 'mod', 'user')"],
    ];

    public function up(): void
    {
        DB::table('comments')->where('rating', '<', 1)->update(['rating' => 1]);
        DB::table('comments')->where('rating', '>', 5)->update(['rating' => 5]);

        Schema::table('real_estates', function (Blueprint $table) {
            $table->index('user_id');
            $table->index('address_id');
            $table->index('type');
            $table->index('price');
            $table->index('is_occupied');
        });

        Schema::table('addresses', function (Blueprint $table) {
            $table->index(['state', 'city']);
        });

        Schema::table('photos', function (Blueprint $table) {
            $table->index('real_estate_id');
        });

        Schema::table('rentals', function (Blueprint $table) {
            $table->index('user_id');
            $table->index(['real_estate_id', 'rent_start']);
        });

        Schema::table('comments', function (Blueprint $table) {
            $table->unique('rental_id');
            $table->index('user_id');
            $table->unsignedTinyInteger('rating')->comment('Calificación de 1 a 5')->change();
        });

        Schema::table('messages', function (Blueprint $table) {
            $table->index(['user_id', 'created_at']);
        });

        // sqlite no deja agregar checks a tablas existentes
        if (DB::getDriverName() === 'pgsql') {
            foreach (self::CHECKS as $table => $checks) {
                foreach ($checks as $name => $expression) {
                    DB::statement("ALTER TABLE {$table} ADD CONSTRAINT {$name} CHECK ({$expression})");
                }
            }
        }
    }

    public function down(): void
    {
        if (DB::getDriverName() === 'pgsql') {
            foreach (self::CHECKS as $table => $checks) {
                foreach (array_keys($checks) as $name) {
                    DB::statement("ALTER TABLE {$table} DROP CONSTRAINT IF EXISTS {$name}");
                }
            }
        }

        Schema::table('messages', function (Blueprint $table) {
            $table->dropIndex(['user_id', 'created_at']);
        });

        Schema::table('comments', function (Blueprint $table) {
            $table->dropUnique(['rental_id']);
            $table->dropIndex(['user_id']);
            $table->integer('rating')->default(0)->comment('Valoración entre 0 a 4')->change();
        });

        Schema::table('rentals', function (Blueprint $table) {
            $table->dropIndex(['user_id']);
            $table->dropIndex(['real_estate_id', 'rent_start']);
        });

        Schema::table('photos', function (Blueprint $table) {
            $table->dropIndex(['real_estate_id']);
        });

        Schema::table('addresses', function (Blueprint $table) {
            $table->dropIndex(['state', 'city']);
        });

        Schema::table('real_estates', function (Blueprint $table) {
            $table->dropIndex(['user_id']);
            $table->dropIndex(['address_id']);
            $table->dropIndex(['type']);
            $table->dropIndex(['price']);
            $table->dropIndex(['is_occupied']);
        });
    }
};
