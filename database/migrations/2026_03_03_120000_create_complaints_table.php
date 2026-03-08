<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('complaints', function (Blueprint $table) {
            $table->id();

            // Auto-generated unique code (e.g., COMP-2026-AB12CD)
            $table->string('code', 50)->unique();

            // FK: the citizen who submitted the complaint
            $table->unsignedBigInteger('citizen_id');
            $table->foreign('citizen_id')
                ->references('id')
                ->on('citizens')
                ->cascadeOnDelete();

            // FK: the damage report this complaint relates to
            $table->unsignedBigInteger('damage_report_id');
            $table->foreign('damage_report_id')
                ->references('id')
                ->on('damage_reports')
                ->cascadeOnDelete();

            // FK: denormalized neighborhood for faster supervisor routing
            $table->unsignedBigInteger('neighborhood_id')->nullable();
            $table->foreign('neighborhood_id')
                ->references('id')
                ->on('neighborhoods')
                ->nullOnDelete();

            // Complaint content
            $table->text('description');

            // Complaint status workflow
            $table->string('status')->default('PENDING');

            // Escalation hierarchy level (1, 2, or 3)
            $table->tinyInteger('current_level')->default(1);

            // FK: the user (supervisor/admin) currently handling the complaint
            $table->unsignedBigInteger('assigned_to_user_id')->nullable();
            $table->foreign('assigned_to_user_id')
                ->references('id')
                ->on('users')
                ->nullOnDelete();

            // SLA deadline — when auto-escalation should trigger
            $table->timestamp('sla_deadline')->nullable();

            // Supervisor response text
            $table->text('response')->nullable();

            // Timestamps for status transitions
            $table->timestamp('resolved_at')->nullable();
            $table->timestamp('closed_at')->nullable();

            $table->timestamps();
            $table->softDeletes();

            // Indexes for query performance
            $table->index('citizen_id');
            $table->index('damage_report_id');
            $table->index('status');
            $table->index('current_level');
            $table->index('sla_deadline');
            $table->index('assigned_to_user_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('complaints');
    }
};
