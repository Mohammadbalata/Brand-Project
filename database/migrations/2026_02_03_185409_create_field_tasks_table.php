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
        Schema::create('field_tasks', function (Blueprint $table) {
            $table->id();
            $table->foreignId('damage_report_id')->constrained()->cascadeOnDelete();
            $table->foreignId('assigned_team_id')->constrained('field_teams');
            $table->foreignId('activated_by')->constrained('users');
            $table->string('priority')->default('medium'); // low, medium, high, urgent
            $table->integer('sla_hours')->nullable();
            $table->string('status')->default('active'); // active, completed, cancelled
            $table->text('activation_reason');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('field_tasks');
    }
};
