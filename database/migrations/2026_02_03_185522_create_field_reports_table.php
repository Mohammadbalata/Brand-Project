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
        Schema::create('field_reports', function (Blueprint $table) {
            $table->id();
            $table->foreignId('field_task_id')->constrained()->cascadeOnDelete();
            $table->foreignId('executed_by')->constrained('users');
            $table->timestamp('arrived_at')->nullable();
            $table->timestamp('left_at')->nullable();
            $table->decimal('actual_latitude', 10, 7)->nullable();
            $table->decimal('actual_longitude', 10, 7)->nullable();
            $table->string('result'); // true, partial, false, dangerous
            $table->string('final_damage_level')->nullable();
            $table->text('recommendations')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('field_reports');
    }
};
