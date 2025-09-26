<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('transactions', function (Blueprint $table) {
            $table->id();
            $table->string('type'); // DEPOSIT, TRANSFER, REVERSAL
            $table->foreignId('from_wallet_id')->nullable()->constrained('wallets')->nullOnDelete();
            $table->foreignId('to_wallet_id')->nullable()->constrained('wallets')->nullOnDelete();
            $table->bigInteger('amount_cents'); // sempre positivo
            $table->string('status')->default('COMPLETED'); // COMPLETED | REVERSED
            $table->foreignId('related_id')->nullable()->constrained('transactions')->nullOnDelete(); // reversão aponta p/ original
            $table->string('idempotency_key')->nullable(); // para POST idempotente
            $table->json('meta')->nullable();
            $table->timestamps();

            $table->index(['type', 'created_at']);
            $table->unique(['idempotency_key']); // simples e eficaz
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('transactions');
    }
};
