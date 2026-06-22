<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        DB::statement('alter table "attendances" drop constraint if exists "attendances_status_check"');
        DB::statement('alter table "attendances" alter column "status" type varchar(32)');

        Schema::table('attendances', function (Blueprint $table) {
            if (! Schema::hasColumn('attendances', 'assignment_id')) {
                $table->foreignId('assignment_id')->nullable()->after('work_location_id')->constrained()->nullOnDelete();
            }

            if (! Schema::hasColumn('attendances', 'note')) {
                $table->text('note')->nullable()->after('correction_note');
            }

            if (! Schema::hasColumn('attendances', 'face_error_message')) {
                $table->text('face_error_message')->nullable()->after('note');
            }

            if (! Schema::hasColumn('attendances', 'location_error_message')) {
                $table->text('location_error_message')->nullable()->after('face_error_message');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('attendances', function (Blueprint $table) {
            if (Schema::hasColumn('attendances', 'assignment_id')) {
                $table->dropConstrainedForeignId('assignment_id');
            }

            foreach (['note', 'face_error_message', 'location_error_message'] as $column) {
                if (Schema::hasColumn('attendances', $column)) {
                    $table->dropColumn($column);
                }
            }
        });
    }
};
