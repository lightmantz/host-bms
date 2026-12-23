<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('subscriptions', function (Blueprint $table) {
            $table->id();
            $table->string('reference')->unique();
            $table->foreignId('customer_id')->constrained()->cascadeOnDelete();
            $table->foreignId('hosting_package_id')->constrained();
            $table->foreignId('domain_id')->nullable()->constrained();
            $table->string('hosting_provider')->nullable();
            $table->string('hosting_username')->nullable();
            $table->date('start_date');
            $table->date('expiry_date');
            $table->enum('billing_cycle', ['monthly', 'quarterly', 'annually'])->default('annually');
            $table->decimal('agreed_price', 15, 2);
            $table->decimal('discount', 15, 2)->default(0);
            $table->decimal('tax', 15, 2)->default(0);
            $table->enum('status', [
                'pending', 'active', 'expiring_soon', 'expired',
                'suspended', 'cancelled'
            ])->default('pending');
            $table->text('technical_notes')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->index(['reference', 'status', 'expiry_date']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('subscriptions');
    }
};