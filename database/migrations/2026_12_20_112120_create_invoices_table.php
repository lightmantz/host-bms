<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('invoices', function (Blueprint $table) {
            $table->id();
            $table->string('invoice_number')->unique();
            $table->foreignId('customer_id')->constrained()->cascadeOnDelete();
            $table->enum('invoice_type', [
                'hosting_subscription', 'domain_registration', 'domain_renewal',
                'hosting_renewal', 'computer_repair', 'product_sale',
                'website_development', 'general_service'
            ])->default('general_service');
            $table->date('invoice_date');
            $table->date('due_date');
            $table->decimal('subtotal', 15, 2)->default(0);
            $table->decimal('discount', 15, 2)->default(0);
            $table->decimal('tax', 15, 2)->default(0);
            $table->decimal('total', 15, 2)->default(0);
            $table->decimal('amount_paid', 15, 2)->default(0);
            $table->decimal('outstanding_balance', 15, 2)->default(0);
            $table->enum('status', [
                'draft', 'unpaid', 'partially_paid',
                'paid', 'overdue', 'cancelled'
            ])->default('draft');
            $table->text('notes')->nullable();
            $table->nullableMorphs('reference');
            $table->timestamps();
            $table->softDeletes();

            $table->index(['invoice_number', 'status', 'due_date', 'customer_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('invoices');
    }
};