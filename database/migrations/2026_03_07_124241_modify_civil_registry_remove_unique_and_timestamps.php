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
        Schema::table('civil_registry', function (Blueprint $table) {

            // remove unique constraint
            $table->dropUnique(['national_id']);

            // remove timestamps
            $table->dropColumn(['created_at', 'updated_at']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('civil_registry', function (Blueprint $table) {

            // restore unique constraint
            $table->unique('national_id');

            // restore timestamps
            $table->timestamps();
        });
    }
};
