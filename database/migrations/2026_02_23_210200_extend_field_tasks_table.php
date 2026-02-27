<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('field_tasks', function (Blueprint $table) {
            $table->timestamp('sla_deadline')->nullable()->after('sla_hours');
            $table->timestamp('completed_at')->nullable()->after('status');
            $table->foreignId('approved_by')->nullable()->constrained('users')->nullOnDelete()->after('completed_at');
            $table->boolean('sla_violated')->default(false)->after('approved_by');
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::table('field_tasks', function (Blueprint $table) {
            $table->dropForeign(['approved_by']);
            $table->dropColumn(['sla_deadline', 'completed_at', 'approved_by', 'sla_violated']);
            $table->dropSoftDeletes();
        });
    }
};
