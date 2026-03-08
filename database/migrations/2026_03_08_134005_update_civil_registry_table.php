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

            
            // add indexes
            $table->index('national_id');
            $table->index('father_national_id');
            $table->index('head_of_family_id');

            // remove timestamps
        });
    }


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('civil_registry', function (Blueprint $table) {

            

            // drop indexes
            $table->dropIndex(['national_id']);
            $table->dropIndex(['father_national_id']);
            $table->dropIndex(['head_of_family_id']);

           
        });
    }
};
