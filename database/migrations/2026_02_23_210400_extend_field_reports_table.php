<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('field_reports')) {
            return;
        }

        Schema::table('field_reports', function (Blueprint $table) {
            $table->boolean('is_locked')->default(false)->after('recommendations');
            $table->json('photos')->nullable()->after('is_locked');
            $table->decimal('gps_confirmed_latitude', 10, 7)->nullable()->after('photos');
            $table->decimal('gps_confirmed_longitude', 10, 7)->nullable()->after('gps_confirmed_latitude');
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        if (!Schema::hasTable('field_reports')) {
            return;
        }

        Schema::table('field_reports', function (Blueprint $table) {
            $table->dropColumn(['is_locked', 'photos', 'gps_confirmed_latitude', 'gps_confirmed_longitude']);
            $table->dropSoftDeletes();
        });
    }
};
