<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('hosting_packages', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('code')->unique();
            $table->text('description')->nullable();
            $table->decimal('price', 15, 2);
            $table->enum('billing_cycle', ['monthly', 'quarterly', 'annually'])->default('annually');
            $table->string('disk_space')->nullable();
            $table->string('bandwidth')->nullable();
            $table->integer('websites')->default(1);
            $table->integer('email_accounts')->default(0);
            $table->integer('databases')->default(0);
            $table->boolean('ssl_available')->default(false);
            $table->boolean('backup_available')->default(false);
            $table->boolean('control_panel_available')->default(false);
            $table->text('additional_features')->nullable();
            $table->enum('status', ['active', 'inactive'])->default('active');
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('hosting_packages');
    }
};