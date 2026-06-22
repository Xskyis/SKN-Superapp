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
        Schema::table('users', function (Blueprint $table) {
            if (! Schema::hasColumn('users', 'is_active')) {
                $table->boolean('is_active')->default(true)->after('password');
            }
        });

        Schema::create('payroll_periods', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->unsignedTinyInteger('month');
            $table->unsignedSmallInteger('year');
            $table->date('start_date');
            $table->date('end_date');
            $table->string('status', 32)->default('draft');
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('processed_at')->nullable();
            $table->timestamp('finalized_at')->nullable();
            $table->timestamp('paid_at')->nullable();
            $table->timestamps();
            $table->unique(['month', 'year']);
            $table->index(['status', 'start_date', 'end_date']);
        });

        Schema::table('payrolls', function (Blueprint $table) {
            if (! Schema::hasColumn('payrolls', 'payroll_period_id')) {
                $table->foreignId('payroll_period_id')->nullable()->after('employee_id')->constrained()->nullOnDelete();
            }

            if (! Schema::hasColumn('payrolls', 'gross_salary')) {
                $table->unsignedBigInteger('gross_salary')->default(0)->after('overtime_pay');
            }

            if (! Schema::hasColumn('payrolls', 'generated_at')) {
                $table->timestamp('generated_at')->nullable()->after('status');
            }
        });

        Schema::create('payroll_overtimes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('payroll_id')->constrained()->cascadeOnDelete();
            $table->foreignId('overtime_request_id')->constrained()->restrictOnDelete();
            $table->date('overtime_date');
            $table->decimal('total_hours', 8, 2);
            $table->unsignedBigInteger('rate_per_hour')->default(0);
            $table->unsignedBigInteger('amount')->default(0);
            $table->timestamps();
            $table->unique(['payroll_id', 'overtime_request_id']);
            $table->index('payroll_id');
            $table->index('overtime_request_id');
        });

        Schema::create('payroll_deductions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('payroll_id')->constrained()->cascadeOnDelete();
            $table->foreignId('deduction_type_id')->nullable()->constrained()->nullOnDelete();
            $table->string('type', 64);
            $table->string('name');
            $table->unsignedBigInteger('amount')->default(0);
            $table->text('description')->nullable();
            $table->string('source_type')->nullable();
            $table->unsignedBigInteger('source_id')->nullable();
            $table->timestamps();
            $table->index('payroll_id');
            $table->index('type');
            $table->index(['source_type', 'source_id']);
        });

        Schema::create('leave_request_status_histories', function (Blueprint $table) {
            $table->id();
            $table->foreignId('leave_request_id')->constrained()->cascadeOnDelete();
            $table->string('old_status', 32)->nullable();
            $table->string('new_status', 32);
            $table->foreignId('changed_by')->nullable()->constrained('users')->nullOnDelete();
            $table->text('note')->nullable();
            $table->timestamp('created_at')->nullable();
            $table->index(['leave_request_id', 'created_at']);
        });

        Schema::create('overtime_request_status_histories', function (Blueprint $table) {
            $table->id();
            $table->foreignId('overtime_request_id')->constrained()->cascadeOnDelete();
            $table->string('old_status', 32)->nullable();
            $table->string('new_status', 32);
            $table->foreignId('changed_by')->nullable()->constrained('users')->nullOnDelete();
            $table->text('note')->nullable();
            $table->timestamp('created_at')->nullable();
            $table->index(['overtime_request_id', 'created_at']);
        });

        Schema::create('payroll_status_histories', function (Blueprint $table) {
            $table->id();
            $table->foreignId('payroll_id')->constrained()->cascadeOnDelete();
            $table->string('old_status', 32)->nullable();
            $table->string('new_status', 32);
            $table->foreignId('changed_by')->nullable()->constrained('users')->nullOnDelete();
            $table->text('note')->nullable();
            $table->timestamp('created_at')->nullable();
            $table->index(['payroll_id', 'created_at']);
        });

        $this->addIndexIfMissing('payrolls', 'payrolls_payroll_period_id_index', ['payroll_period_id']);
        $this->addIndexIfMissing('audit_logs', 'audit_logs_actor_id_index', ['actor_id']);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('payroll_status_histories');
        Schema::dropIfExists('overtime_request_status_histories');
        Schema::dropIfExists('leave_request_status_histories');
        Schema::dropIfExists('payroll_deductions');
        Schema::dropIfExists('payroll_overtimes');

        Schema::table('payrolls', function (Blueprint $table) {
            if (Schema::hasColumn('payrolls', 'payroll_period_id')) {
                $table->dropConstrainedForeignId('payroll_period_id');
            }

            foreach (['gross_salary', 'generated_at'] as $column) {
                if (Schema::hasColumn('payrolls', $column)) {
                    $table->dropColumn($column);
                }
            }
        });

        Schema::dropIfExists('payroll_periods');

        Schema::table('users', function (Blueprint $table) {
            if (Schema::hasColumn('users', 'is_active')) {
                $table->dropColumn('is_active');
            }
        });
    }

    private function addIndexIfMissing(string $table, string $index, array $columns): void
    {
        $exists = DB::table('pg_indexes')
            ->where('schemaname', DB::raw('current_schema()'))
            ->where('tablename', $table)
            ->where('indexname', $index)
            ->exists();

        if (! $exists) {
            Schema::table($table, function (Blueprint $table) use ($columns, $index) {
                $table->index($columns, $index);
            });
        }
    }
};
