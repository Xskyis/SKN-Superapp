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
        Schema::create('overtime_rates', function (Blueprint $table) {
            $table->id();
            $table->foreignId('job_class_id')->nullable()->constrained()->cascadeOnDelete();
            $table->string('name');
            $table->enum('calculation_type', ['monthly_salary_divisor', 'fixed_hourly_rate'])->default('monthly_salary_divisor');
            $table->unsignedInteger('salary_divisor')->default(173);
            $table->decimal('multiplier', 5, 2)->default(1.50);
            $table->unsignedBigInteger('fixed_hourly_rate')->nullable();
            $table->date('effective_from');
            $table->date('effective_until')->nullable();
            $table->boolean('is_active')->default(true);
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
            $table->index(['is_active', 'effective_from']);
        });

        Schema::create('deduction_types', function (Blueprint $table) {
            $table->id();
            $table->string('code', 64)->unique();
            $table->string('name');
            $table->enum('category', ['bpjs_health', 'bpjs_employment', 'pph21', 'late', 'loan', 'other']);
            $table->enum('calculation_type', ['fixed', 'percentage', 'manual'])->default('manual');
            $table->decimal('percentage', 5, 2)->nullable();
            $table->unsignedBigInteger('fixed_amount')->nullable();
            $table->boolean('is_active')->default(true);
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });

        Schema::create('employee_deductions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('employee_id')->constrained()->cascadeOnDelete();
            $table->foreignId('deduction_type_id')->constrained()->restrictOnDelete();
            $table->string('period', 7);
            $table->unsignedBigInteger('amount')->default(0);
            $table->text('notes')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
            $table->index(['period']);
            $table->unique(['employee_id', 'deduction_type_id', 'period']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('employee_deductions');
        Schema::dropIfExists('deduction_types');
        Schema::dropIfExists('overtime_rates');
    }
};
