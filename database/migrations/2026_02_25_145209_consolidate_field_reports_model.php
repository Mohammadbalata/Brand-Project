<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('field_task_reports', function (Blueprint $table) {
            $table->timestamp('arrived_at')->nullable()->after('submitted_by');
            $table->timestamp('left_at')->nullable()->after('arrived_at');
            $table->decimal('actual_latitude', 10, 7)->nullable()->after('left_at');
            $table->decimal('actual_longitude', 10, 7)->nullable()->after('actual_latitude');
            $table->string('result')->nullable()->after('actual_longitude'); // true, partial, false, dangerous
            $table->string('final_damage_level')->nullable()->after('result');
            $table->text('recommendations')->nullable()->after('final_damage_level');
            $table->boolean('is_locked')->default(false)->after('recommendations');
            $table->json('photos')->nullable()->after('is_locked');
            $table->decimal('gps_confirmed_latitude', 10, 7)->nullable()->after('photos');
            $table->decimal('gps_confirmed_longitude', 10, 7)->nullable()->after('gps_confirmed_latitude');
        });

        // Migrate data if tables exist
        if (Schema::hasTable('field_reports')) {
            $reports = DB::table('field_reports')->get();
            foreach ($reports as $report) {
                // Find or create a matching field_task_report
                // In the current system, there should be a 1:1 or N:1 relation via field_task_id

                $fieldTask = DB::table('field_tasks')->find($report->field_task_id);

                DB::table('field_task_reports')->insert([
                    'damage_report_id' => $fieldTask ? $fieldTask->damage_report_id : null,
                    'field_team_id' => $fieldTask ? $fieldTask->assigned_team_id : null,
                    'field_task_id' => $report->field_task_id,
                    'submitted_by' => $report->executed_by,
                    'arrived_at' => $report->arrived_at,
                    'left_at' => $report->left_at,
                    'actual_latitude' => $report->actual_latitude,
                    'actual_longitude' => $report->actual_longitude,
                    'result' => $report->result,
                    'final_damage_level' => $report->final_damage_level,
                    'recommendations' => $report->recommendations,
                    'is_locked' => true, // Old reports are likely locked
                    'created_at' => $report->created_at,
                    'updated_at' => $report->updated_at,
                ]);
            }

            Schema::dropIfExists('field_reports');
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Re-creating the table is complex due to dropped data, 
        // but for safety we define the structure.
        Schema::create('field_reports', function (Blueprint $table) {
            $table->id();
            $table->foreignId('field_task_id')->constrained()->cascadeOnDelete();
            $table->foreignId('executed_by')->constrained('users');
            $table->timestamp('arrived_at')->nullable();
            $table->timestamp('left_at')->nullable();
            $table->decimal('actual_latitude', 10, 7)->nullable();
            $table->decimal('actual_longitude', 10, 7)->nullable();
            $table->string('result');
            $table->string('final_damage_level')->nullable();
            $table->text('recommendations')->nullable();
            $table->boolean('is_locked')->default(false);
            $table->json('photos')->nullable();
            $table->decimal('gps_confirmed_latitude', 10, 7)->nullable();
            $table->decimal('gps_confirmed_longitude', 10, 7)->nullable();
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::table('field_task_reports', function (Blueprint $table) {
            $table->dropColumn([
                'arrived_at',
                'left_at',
                'actual_latitude',
                'actual_longitude',
                'result',
                'final_damage_level',
                'recommendations',
                'is_locked',
                'photos',
                'gps_confirmed_latitude',
                'gps_confirmed_longitude'
            ]);
        });
    }
};
