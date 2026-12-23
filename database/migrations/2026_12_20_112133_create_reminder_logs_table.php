<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('reminder_logs', function (Blueprint $table) {
            $table->id();
            $table->morphs('remindable');
            $table->string('reminder_type'); // 30, 14, 7, expiry, overdue
            $table->string('recipient_email');
            $table->enum('status', ['pending', 'sent', 'failed'])->default('pending');
            $table->text('response')->nullable();
            $table->timestamp('sent_at')->nullable();
            $table->timestamps();

            $table->index(['remindable_type', 'remindable_id', 'reminder_type'], 'reminder_unique_idx');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('reminder_logs');
    }
};