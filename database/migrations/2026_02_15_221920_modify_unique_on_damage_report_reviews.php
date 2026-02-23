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
        Schema::table('damage_report_reviews', function (Blueprint $table) {
            $table->dropForeign(['damage_report_id']);

            $table->dropUnique('damage_report_reviews_damage_report_id_field_name_unique');

            $table->unique(
                ['damage_report_id', 'field_name', 'reviewed_by'],
                'damage_report_reviews_unique_review'
            );

            $table->foreign('damage_report_id')
                ->references('id')
                ->on('damage_reports')
                ->cascadeOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('damage_report_reviews', function (Blueprint $table) {
            $table->dropUnique('damage_report_reviews_unique_review');

            $table->unique(
                ['damage_report_id', 'field_name'],
                'damage_report_reviews_damage_report_id_field_name_unique'
            );
        });
    }
};
