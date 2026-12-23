<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('payments', function (Blueprint $table) {
            $table->id();
            $table->string('payment_reference')->unique();
            $table->foreignId('customer_id')->constrained()->cascadeOnDelete();
            $table->date('payment_date');
            $table->decimal('amount', 15, 2);
            $table->enum('method', [
                'mpesa', 'airtel_money', 'tigo_pesa', 'halopesa',
                'bank_transfer', 'cash', 'other'
            ]);
            $table->string('transaction_reference')->nullable();
            $table->string('receiving_account')->nullable();
            $table->foreignId('recorded_by')->nullable()->constrained('users');
            $table->text('notes')->nullable();
            $table->boolean('reversed')->default(false);
            $table->timestamp('reversed_at')->nullable();
            $table->foreignId('reversed_by')->nullable()->constrained('users');
            $table->text('reversal_reason')->nullable();
            $table->timestamps();

            $table->index(['payment_reference', 'payment_date', 'method']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('payments');
    }
};