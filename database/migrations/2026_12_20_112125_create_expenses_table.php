<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('expenses', function (Blueprint $table) {
            $table->id();
            $table->string('reference')->unique();
            $table->foreignId('expense_category_id')->constrained();
            $table->text('description');
            $table->decimal('amount', 15, 2);
            $table->date('expense_date');
            $table->enum('payment_method', [
                'mpesa', 'airtel_money', 'tigo_pesa', 'halopesa',
                'bank_transfer', 'cash', 'other'
            ])->default('cash');
            $table->string('supplier_payee')->nullable();
            $table->string('reference_number')->nullable();
            $table->foreignId('recorded_by')->nullable()->constrained('users');
            $table->enum('approval_status', ['pending', 'approved', 'rejected'])->default('approved');
            $table->foreignId('approved_by')->nullable()->constrained('users');
            $table->timestamp('approved_at')->nullable();
            $table->timestamps();

            $table->index(['reference', 'expense_date']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('expenses');
    }
};