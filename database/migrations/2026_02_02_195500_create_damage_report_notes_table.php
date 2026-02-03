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
        Schema::create('damage_report_notes', function (Blueprint $table) {
            $table->id();


            $table->unsignedBigInteger('damage_report_id')
                ->nullable();
            $table->foreign('damage_report_id')
                ->references('id')
                ->on('damage_reports')
                ->nullOnDelete();


            $table->unsignedBigInteger('user_id')
                ->nullable();

            $table->foreign('user_id')
                ->references('id')
                ->on('users')
                ->nullOnDelete();

            $table->text('note');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('damage_report_notes');
    }
};
