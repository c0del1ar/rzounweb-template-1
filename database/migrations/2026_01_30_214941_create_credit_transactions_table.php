<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('credit_transactions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')
                ->constrained()
                ->cascadeOnDelete();

            // credit amount (+ / -)
            $table->bigInteger('amount');

            // transaction type
            $table->string('type', 32);
            // contoh: earn, spend, refund, bonus, admin_adjust

            // source of transaction
            $table->string('source', 64)->nullable();
            // contoh: ai_prompt, subscription, promo, manual

            // untuk idempotency & tracing
            $table->string('reference_id', 100)->nullable();

            $table->text('description')->nullable();
            $table->timestamps();

            $table->index(['user_id', 'created_at']);
            $table->index('type');
            $table->index('source');
            $table->unique(['reference_id', 'type'], 'credit_tx_reference_unique');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('credit_transactions');
    }
};
