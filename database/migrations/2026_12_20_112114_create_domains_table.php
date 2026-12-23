<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('domains', function (Blueprint $table) {
            $table->id();
            $table->string('name')->unique();
            $table->foreignId('customer_id')->constrained()->cascadeOnDelete();
            $table->string('extension');
            $table->string('registrar')->nullable();
            $table->date('registration_date')->nullable();
            $table->date('expiry_date')->nullable();
            $table->date('renewal_date')->nullable();
            $table->decimal('registration_cost', 15, 2)->default(0);
            $table->decimal('selling_price', 15, 2)->default(0);
            $table->string('nameservers')->nullable();
            $table->boolean('auto_renewal')->default(false);
            $table->enum('status', [
                'active', 'expiring_soon', 'expired',
                'pending_registration', 'pending_renewal',
                'suspended', 'cancelled'
            ])->default('active');
            $table->text('notes')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->index(['name', 'status', 'expiry_date']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('domains');
    }
};