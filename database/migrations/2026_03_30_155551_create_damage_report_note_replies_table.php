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
        Schema::create('damage_report_note_replies', function (Blueprint $table) {
            $table->id();

            $table->foreignId('note_id')
                ->constrained('damage_report_notes')
                ->cascadeOnDelete();

            $table->foreignId('citizen_id')
                ->constrained('citizens')
                ->cascadeOnDelete();

            $table->text('content');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('damage_report_note_replies');
    }
};
