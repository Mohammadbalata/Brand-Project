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
        Schema::create('citizens', function (Blueprint $table) {
            $table->id();
            $table->string('national_id')->unique();
            $table->string('full_name');
            $table->string('avatar')->nullable();
            $table->string('phone_number')->unique()->nullable();
            $table->string('email')->unique()->nullable();
            $table->string('whatsapp_number')->unique()->nullable();
            $table->string('password')->nullable();
            $table->string('mother_name')->nullable();
            $table->integer('family_members_number')->nullable();
            $table->string('place_of_birth')->nullable();
            $table->string('country')->nullable();
            $table->date('date_of_birth')->nullable();
            $table->enum('gender', ['MALE', 'FEMALE'])->nullable();
            $table->enum('marital_status', ['SINGLE', 'MARRIED', 'DIVORCED', 'WIDOWED'])->nullable();
            $table->enum('status', ['ALIVE', 'DEAD'])->default('ALIVE');
            $table->enum('verification_status', ['PENDING', 'NATIONAL_ID_VERIFIED', 'QUESTIONS_VERIFIED', 'VERIFIED'])->default('PENDING');
            $table->json('current_location')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('citizens');
    }
};
