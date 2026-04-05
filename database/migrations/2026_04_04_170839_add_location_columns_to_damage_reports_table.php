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
        Schema::table('damage_reports', function (Blueprint $table) {

            $table->dropColumn('landmark');
            

            $table->unsignedBigInteger('governorate_id')->nullable();
            $table->foreign('governorate_id')
                ->references('id')
                ->on('governorates')
                ->nullOnDelete();

            $table->unsignedBigInteger('municipality_id')->nullable();
            $table->foreign('municipality_id')
                ->references('id')
                ->on('municipalities')
                ->nullOnDelete();

            $table->unsignedBigInteger('landmark_id')->nullable();
            $table->foreign('landmark_id')
                ->references('id')
                ->on('landmarks')
                ->nullOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('damage_reports', function (Blueprint $table) {
            $table->string('landmark')->nullable();
            $table->dropForeign(['governorate_id', 'municipality_id', 'landmark_id']);
            $table->dropColumn(['governorate_id', 'municipality_id', 'landmark_id']);
        });
    }
};
