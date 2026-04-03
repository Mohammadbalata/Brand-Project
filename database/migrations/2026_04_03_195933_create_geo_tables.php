<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('governorates', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->decimal('latitude', 10, 7)->nullable();
            $table->decimal('longitude', 10, 7)->nullable();
            $table->timestamps();
        });

        Schema::create('municipalities', function (Blueprint $table) {
            $table->id();
            $table->foreignId('governorate_id')
                ->constrained('governorates')
                ->cascadeOnDelete();

            $table->string('name');
            $table->decimal('latitude', 10, 7)->nullable();
            $table->decimal('longitude', 10, 7)->nullable();

            $table->timestamps();
        });

         Schema::table('neighborhoods', function (Blueprint $table) {
            $table->dropColumn('name_en');

            $table->foreignId('municipality_id')
                  ->after('id')
                  ->nullable()
                  ->constrained()
                  ->cascadeOnDelete();
        });

         Schema::create('landmarks', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->foreignId('neighborhood_id')
                ->constrained('neighborhoods')
                ->cascadeOnDelete();
                
            $table->decimal('latitude', 10, 7)->nullable();
            $table->decimal('longitude', 10, 7)->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('governorates');
        Schema::dropIfExists('municipalities');
        Schema::table('neighborhoods', function (Blueprint $table) {
            $table->dropForeign(['municipality_id']);
            $table->dropColumn('municipality_id');

        });
        Schema::dropIfExists('landmarks');
    }
};
