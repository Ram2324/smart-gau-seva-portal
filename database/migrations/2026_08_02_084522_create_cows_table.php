<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('cows', function (Blueprint $table) {
            $table->id();
            $table->foreignId('gaushala_id')->constrained()->onDelete('cascade');
            $table->string('tag_number')->unique();
            $table->string('name')->nullable();
            $table->string('breed')->nullable();
            $table->integer('age')->nullable();
            $table->enum('gender', ['male', 'female']);
            $table->enum('health_status', ['healthy', 'sick', 'critical', 'recovering'])->default('healthy');
            $table->string('photo')->nullable();
            $table->boolean('adopted')->default(false);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('cows');
    }
};