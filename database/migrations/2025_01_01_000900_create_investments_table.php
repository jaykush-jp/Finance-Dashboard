<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('investments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('name');
            $table->enum('type', ['mutual_fund', 'stock', 'gold', 'fd', 'rd', 'crypto', 'ppf', 'nps', 'real_estate', 'other'])->default('other');
            $table->decimal('invested_amount', 15, 2);
            $table->decimal('current_value', 15, 2);
            $table->date('purchased_on')->nullable();
            $table->text('notes')->nullable();
            $table->softDeletes();
            $table->timestamps();

            $table->index(['user_id', 'type']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('investments');
    }
};
