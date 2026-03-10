<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('complaints', function (Blueprint $table) {
            // Who responded to the complaint
            $table->unsignedBigInteger('responded_by')->nullable()->after('response');
            $table->foreign('responded_by')
                ->references('id')
                ->on('users')
                ->nullOnDelete();

            // When the response was given
            $table->timestamp('responded_at')->nullable()->after('responded_by');

            // Private supervisor notes (not visible to citizen)
            $table->text('internal_notes')->nullable()->after('responded_at');

            // How the complaint was resolved
            $table->string('resolution_type')->nullable()->after('internal_notes');
        });
    }

    public function down(): void
    {
        Schema::table('complaints', function (Blueprint $table) {
            $table->dropForeign(['responded_by']);
            $table->dropColumn([
                'responded_by',
                'responded_at',
                'internal_notes',
                'resolution_type',
            ]);
        });
    }
};
