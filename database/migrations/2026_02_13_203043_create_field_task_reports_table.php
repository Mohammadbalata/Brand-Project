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
        Schema::create('field_task_reports', function (Blueprint $table) {
            $table->id();

            $table->foreignId('damage_report_id')
                ->constrained('damage_reports')
                ->cascadeOnDelete();

            $table->foreignId('field_team_id')
                ->constrained('field_teams')
                ->cascadeOnDelete();

            $table->foreignId('field_task_id')
                ->constrained('field_tasks')
                ->cascadeOnDelete();

             $table->foreignId('submitted_by')
                ->constrained('users')
                ->cascadeOnDelete();

            $table->string('status')->nullable();

            
            $table->softDeletes();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('field_task_reports');
    }
};
