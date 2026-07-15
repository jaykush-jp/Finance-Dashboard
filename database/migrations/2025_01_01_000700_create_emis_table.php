<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('emis', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('bank_account_id')->nullable()->constrained('bank_accounts')->nullOnDelete();
            $table->string('loan_name');
            $table->decimal('principal', 15, 2);
            $table->decimal('interest_rate', 6, 2)->default(0);
            $table->decimal('emi_amount', 15, 2);
            $table->unsignedSmallInteger('total_months');
            $table->unsignedSmallInteger('paid_months')->default(0);
            $table->date('next_due_date')->nullable()->index();
            $table->enum('status', ['active', 'closed', 'paused'])->default('active');
            $table->softDeletes();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('emis');
    }
};
