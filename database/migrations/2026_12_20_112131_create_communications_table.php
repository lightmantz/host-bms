<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('communications', function (Blueprint $table) {
            $table->id();
            $table->foreignId('customer_id')->nullable()->constrained()->nullOnDelete();
            $table->string('sender_email');
            $table->string('recipient_email');
            $table->string('subject');
            $table->longText('body');
            $table->json('attachments')->nullable();
            $table->enum('delivery_status', ['pending', 'sent', 'failed'])->default('pending');
            $table->text('error_message')->nullable();
            $table->nullableMorphs('related');
            $table->timestamps();

            $table->index(['customer_id', 'delivery_status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('communications');
    }
};