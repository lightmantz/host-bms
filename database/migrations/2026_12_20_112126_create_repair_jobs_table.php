<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('repair_jobs', function (Blueprint $table) {
            $table->id();
            $table->string('job_number')->unique();
            $table->foreignId('customer_id')->constrained()->cascadeOnDelete();
            $table->string('device_type');
            $table->string('brand')->nullable();
            $table->string('model')->nullable();
            $table->string('serial_number')->nullable();
            $table->text('reported_problem');
            $table->text('accessories_received')->nullable();
            $table->text('physical_condition')->nullable();
            $table->date('date_received');
            $table->foreignId('assigned_technician_id')->nullable()->constrained('users');
            $table->date('estimated_completion_date')->nullable();
            $table->decimal('repair_cost', 15, 2)->default(0);
            $table->enum('status', [
                'received', 'under_diagnosis', 'awaiting_customer_approval',
                'awaiting_parts', 'in_progress', 'completed',
                'ready_for_collection', 'delivered', 'cancelled'
            ])->default('received');
            $table->text('diagnosis_notes')->nullable();
            $table->text('repair_notes')->nullable();
            $table->decimal('labor_cost', 15, 2)->default(0);
            $table->decimal('parts_cost', 15, 2)->default(0);
            $table->timestamp('delivered_at')->nullable();
            $table->timestamps();

            $table->index(['job_number', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('repair_jobs');
    }
};