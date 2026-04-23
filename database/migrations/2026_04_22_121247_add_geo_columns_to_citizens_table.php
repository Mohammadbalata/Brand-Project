<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('citizens', function (Blueprint $table) {

            $table->foreignId('governorate_id')
                ->nullable()
                ->constrained('governorates')
                ->nullOnDelete();

            $table->foreignId('municipality_id')
                ->nullable()
                ->constrained('municipalities')
                ->nullOnDelete();

            $table->foreignId('neighborhood_id')
                ->nullable()
                ->constrained('neighborhoods')
                ->nullOnDelete();

            $table->foreignId('landmark_id')
                ->nullable()
                ->constrained('landmarks')
                ->nullOnDelete();

            $table->string('accommodation_place')->nullable();
            $table->string('address')->nullable();

            $table->decimal('latitude', 10, 7)->nullable();
            $table->decimal('longitude', 10, 7)->nullable();

            $table->dropColumn('current_location');
        });
    }

    public function down(): void
    {
        Schema::table('citizens', function (Blueprint $table) {

            $table->dropForeign(['governorate_id']);
            $table->dropForeign(['municipality_id']);
            $table->dropForeign(['neighborhood_id']);
            $table->dropForeign(['landmark_id']);

            $table->dropColumn([
                'governorate_id',
                'municipality_id',
                'neighborhood_id',
                'landmark_id',
                'accommodation_place',
                'address',
                'latitude',
                'longitude',
            ]);

            $table->json('current_location')->nullable();
        });
    }
};
