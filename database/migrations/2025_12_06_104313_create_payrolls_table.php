<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
{
    Schema::create('payrolls', function (Blueprint $table) {
        $table->id();
        $table->foreignId('employee_id')->constrained()->onDelete('cascade');
        $table->string('bulan'); // Format: 01-2025
        
        // Income
        $table->decimal('basic_salary', 15, 2);
        $table->decimal('allowance_fixed', 15, 2);
        $table->decimal('incentive', 15, 2)->default(0);
        $table->decimal('overtime_pay', 15, 2)->default(0);
        
        // Deduction
        $table->integer('absent_days')->default(0); // Dari API
        $table->decimal('nwnp_deduction', 15, 2)->default(0);
        $table->decimal('bpjs_deduction', 15, 2)->default(0);
        
        // Total & Status
        $table->decimal('total_salary', 15, 2);
        $table->enum('status', ['draft', 'approved'])->default('draft'); // Untuk Supervisor
        $table->timestamps();
    });
}
};
