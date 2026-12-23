<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('projects', function (Blueprint $table) {
            $table->id();
            $table->string('project_reference')->unique();
            $table->string('project_name');
            $table->foreignId('customer_id')->constrained()->cascadeOnDelete();
            $table->text('description')->nullable();
            $table->date('start_date')->nullable();
            $table->date('expected_completion_date')->nullable();
            $table->foreignId('assigned_developer_id')->nullable()->constrained('users');
            $table->decimal('contract_amount', 15, 2)->default(0);
            $table->decimal('amount_paid', 15, 2)->default(0);
            $table->decimal('outstanding_balance', 15, 2)->default(0);
            $table->enum('status', [
                'pending', 'planning', 'in_progress', 'awaiting_customer_feedback',
                'testing', 'completed', 'delivered', 'cancelled'
            ])->default('pending');
            $table->timestamps();

            $table->index(['project_reference', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('projects');
    }
};