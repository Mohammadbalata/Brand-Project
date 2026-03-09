<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * Adds missing performance indexes to the civil_registry table.
     *
     * Already indexed: national_id, father_national_id, head_of_family_id
     * New: mother_national_id, relationship, and composite indexes.
     */
    public function up(): void
    {
        Schema::table('civil_registry', function (Blueprint $table) {
            // Single-column indexes for foreign-key style lookups
            $table->index('mother_national_id');  // used in EXISTS and WHERE queries
            $table->index('relationship');         // used in WHERE clauses for spouse/child/parent queries

            // Composite indexes for the most common multi-column query patterns:
            // 1. Finding family members by head + role (e.g. siblings, spouse)
            $table->index(['head_of_family_id', 'relationship'], 'civil_registry_head_relationship_index');

            // 2. Finding all children of a person (covers both father and mother paths)
            $table->index(['father_national_id', 'mother_national_id'], 'civil_registry_parents_index');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('civil_registry', function (Blueprint $table) {
            $table->dropIndex(['mother_national_id']);
            $table->dropIndex(['relationship']);
            $table->dropIndex('civil_registry_head_relationship_index');
            $table->dropIndex('civil_registry_parents_index');
        });
    }
};
