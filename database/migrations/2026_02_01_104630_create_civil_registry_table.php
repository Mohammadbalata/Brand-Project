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
        Schema::create('civil_registry', function (Blueprint $table) {
            $table->id(); 
            $table->string('national_id', 50)->unique();
            $table->string('first_name', 100)->nullable();
            $table->string('father_name', 100)->nullable();
            $table->string('grandfather_name', 100)->nullable();
            $table->string('last_name', 100)->nullable();
            $table->string('gender', 10)->nullable();
            $table->string('region', 100)->nullable();
            $table->string('city', 100)->nullable();
            $table->string('street', 100)->nullable();
            $table->string('father_national_id', 50)->nullable();
            $table->string('mother_national_id', 50)->nullable();
            $table->date('birth_date')->nullable();
            $table->string('marital_status', 50)->nullable();
            $table->date('death_date')->nullable();
            $table->string('religion', 50)->nullable();
            $table->string('country_of_birth', 100)->nullable();
            $table->string('head_of_family_id', 50)->nullable();
            $table->string('relationship', 50)->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('civil_registry');
    }
};
