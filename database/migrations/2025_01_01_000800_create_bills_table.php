<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('bills', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('bank_account_id')->nullable()->constrained('bank_accounts')->nullOnDelete();
            $table->string('name');
            $table->enum('type', ['bill', 'subscription'])->default('bill')->index();
            $table->string('category')->nullable();
            $table->decimal('amount', 15, 2);
            $table->date('due_date')->index();
            $table->enum('frequency', ['weekly', 'monthly', 'quarterly', 'yearly', 'once'])->default('monthly');
            $table->unsignedTinyInteger('reminder_days')->default(3);
            $table->boolean('is_paid')->default(false);
            $table->boolean('auto_pay')->default(false);
            $table->string('icon')->nullable();
            $table->softDeletes();
            $table->timestamps();

            $table->index(['user_id', 'type', 'due_date']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bills');
    }
};
