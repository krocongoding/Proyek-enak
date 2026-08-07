<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('payments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('cart_id')->constrained();
            $table->foreignId('user_id')->constrained();

            // qr | transfer
            $table->string('method', 20);

            // For QR: can store reference; for transfer: transfer reference.
            $table->string('reference_code')->nullable();

            // Uploaded proof
            $table->string('proof_path')->nullable();
            $table->string('proof_original_name')->nullable();

            // status: pending/paid/rejected
            $table->string('status')->default('paid');

            $table->double('amount', 10, 2)->default(0);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('payments');
    }
};

