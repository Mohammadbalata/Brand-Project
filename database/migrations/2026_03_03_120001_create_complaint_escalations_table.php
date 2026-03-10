<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('complaint_escalations', function (Blueprint $table) {
            $table->id();

            // FK: which complaint was escalated
            $table->unsignedBigInteger('complaint_id');
            $table->foreign('complaint_id')
                ->references('id')
                ->on('complaints')
                ->cascadeOnDelete();

            // Escalation details
            $table->tinyInteger('from_level');         // Source level (1 or 2)
            $table->tinyInteger('to_level');           // Destination level (2 or 3)

            // FK: who was handling it before (nullable if unassigned)
            $table->unsignedBigInteger('from_user_id')->nullable();
            $table->foreign('from_user_id')
                ->references('id')
                ->on('users')
                ->nullOnDelete();

            // FK: who it was escalated to (nullable if no one found)
            $table->unsignedBigInteger('to_user_id')->nullable();
            $table->foreign('to_user_id')
                ->references('id')
                ->on('users')
                ->nullOnDelete();

            // Reason for escalation
            $table->string('reason')->default('sla_deadline_exceeded');

            // When escalation occurred
            $table->timestamp('escalated_at');

            $table->timestamps();

            // Index for quick lookups
            $table->index('complaint_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('complaint_escalations');
    }
};
