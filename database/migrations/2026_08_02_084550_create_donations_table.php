<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('donations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('donor_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('gaushala_id')->constrained('gaushalas')->onDelete('cascade');
            $table->decimal('amount', 10, 2);
            $table->enum('payment_status', ['success', 'pending', 'failed'])->default('pending');
            $table->string('transaction_id')->unique();
            $table->enum('purpose', ['general', 'medical', 'food'])->default('general');
            $table->timestamp('donated_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('donations');
    }
};